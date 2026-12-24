#!/usr/bin/env node
/** Compare the released contract and the incoming contract as seen by SDK users. */
import { mkdtempSync, readFileSync, rmSync, writeFileSync } from "node:fs";
import { execFileSync } from "node:child_process";
import { resolve, dirname } from "node:path";
import { fileURLToPath } from "node:url";
import { forSdkComparison } from "./sdk-comparison.mjs";

const root = resolve(dirname(fileURLToPath(import.meta.url)), "..");
const previous = "openapi.previous.json";
const current = "openapi.json";

function hasNativeOasdiff() {
  try {
    execFileSync("oasdiff", ["--version"], { stdio: "ignore" });
    return true;
  } catch {
    return false;
  }
}

// Only the comparison copies are disposable. A missing baseline is an error.
const dir = mkdtempSync(resolve(root, ".oasdiff-"));
try {
  for (const name of [previous, current]) {
    const spec = JSON.parse(readFileSync(resolve(root, name), "utf8"));
    writeFileSync(resolve(dir, name), JSON.stringify(forSdkComparison(spec)));
  }

  const args = ["breaking", "--fail-on", "ERR", "--allow-external-refs=false"];
  if (hasNativeOasdiff()) {
    execFileSync("oasdiff", [...args, resolve(dir, previous), resolve(dir, current)], { stdio: "inherit" });
  } else {
    execFileSync("docker", [
      "run", "--rm", "--network=none", "-v", `${dir}:/specs:ro`,
      // Match the native release pinned in CI. The moving tag changes severities.
      "tufin/oasdiff:v1.16.0", ...args, `/specs/${previous}`, `/specs/${current}`,
    ], { stdio: "inherit" });
  }
} catch (error) {
  console.error(error.message);
  process.exitCode = error.status || 1;
} finally {
  rmSync(dir, { recursive: true, force: true });
}
