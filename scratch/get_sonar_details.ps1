$token = "sqa_e2aecfd4548d523b501451da4881e5b474c53811:"
$auth = [Convert]::ToBase64String([Text.Encoding]::ASCII.GetBytes($token))
$headers = @{ Authorization = "Basic " + $auth }

$issues = Invoke-RestMethod -Uri "http://localhost:9000/api/issues/search?componentKeys=aupfich&ps=100" -Headers $headers
foreach ($i in $issues.issues) {
    $file = ($i.component -split ":")[-1]
    Write-Output "[$($i.severity)] [$($i.type)] ${file} (Line $($i.line)) -> $($i.message) [Rule: $($i.rule)]"
}
