<?php

$currentBranch = getenv('CI_COMMIT_BRANCH');
if ($currentBranch === 'develop' || $currentBranch === 'main') {
    echo "Branche d'intégration ($currentBranch) : validation des messages de commit ignorée.\n";
    exit(0);
}

$regex = '/^(feat|fix|refactor|test|docs|ci|build|chore)(\([a-zA-Z0-9_-]+\))?: .+/';
$targetBranch = getenv('CI_MERGE_REQUEST_TARGET_BRANCH_NAME') ?: 'develop';

echo "Vérification des messages de commit (Conventional Commits)...\n";

$cmd = "git log --no-merges origin/{$targetBranch}..HEAD --pretty=format:'%s' 2>/dev/null";
$raw = shell_exec($cmd);

if (empty(trim((string) $raw))) {
    $raw = shell_exec("git log -n 5 --pretty=format:'%s'");
}

$commits = array_filter(array_map('trim', explode("\n", (string) $raw)));

$failed = false;
foreach ($commits as $msg) {
    $lower = strtolower($msg);
    if (
        empty($msg) ||
        str_starts_with($lower, 'merge ') ||
        str_starts_with($lower, 'initial commit') ||
        str_starts_with($lower, 'chore/') ||
        str_starts_with($lower, 'feat/') ||
        str_starts_with($lower, 'fix/') ||
        str_contains($lower, 'see merge request')
    ) {
        continue;
    }
    if (preg_match($regex, $msg)) {
        echo " [OK] $msg\n";
    } else {
        echo " [FAIL] Message non conforme : $msg\n";
        $failed = true;
    }
}

if ($failed) {
    echo "ERREUR : Un ou plusieurs messages de commit ne respectent pas le format Conventional Commits.\n";
    echo "Format attendu : type(portée): description (ex: feat(ticket): add creation dto)\n";
    exit(1);
}

echo "Tous les messages de commit sont conformes.\n";
