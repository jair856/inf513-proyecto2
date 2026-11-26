$token = "sqa_e2aecfd4548d523b501451da4881e5b474c53811:"
$auth = [Convert]::ToBase64String([Text.Encoding]::ASCII.GetBytes($token))
$headers = @{ Authorization = "Basic " + $auth }

Write-Output "=== 1. QUALITY GATE STATUS ==="
$qg = Invoke-RestMethod -Uri "http://localhost:9000/api/qualitygates/project_status?projectKey=aupfich" -Headers $headers
$qg.projectStatus | Select-Object status, conditions | ConvertTo-Json -Depth 4

Write-Output "`n=== 2. PROJECT MEASURES ==="
$metricKeys = "bugs,vulnerabilities,security_hotspots,code_smells,coverage,duplicated_lines_density,ncloc,sqale_index,reliability_rating,security_rating,sqale_rating"
$measures = Invoke-RestMethod -Uri "http://localhost:9000/api/measures/component?component=aupfich&metricKeys=$metricKeys" -Headers $headers
$measures.component.measures | Format-Table -Property metric, value -AutoSize

Write-Output "`n=== 3. OPEN ISSUES (ACTIVE) ==="
$openIssues = Invoke-RestMethod -Uri "http://localhost:9000/api/issues/search?componentKeys=aupfich&resolved=false" -Headers $headers
Write-Output "Total active/open issues: $($openIssues.total)"
if ($openIssues.total -gt 0) {
    $openIssues.issues | Select-Object severity, type, rule, @{Name="File"; Expression={($_.component -split ':')[-1]}}, line, message | Format-Table -AutoSize
} else {
    Write-Output "🎉 NO HAY NINGUNA INCIDENCIA ACTIVA. 100% LIMPIO."
}

Write-Output "`n=== 4. CLOSED/RESOLVED ISSUES HISTORY ==="
$closedIssues = Invoke-RestMethod -Uri "http://localhost:9000/api/issues/search?componentKeys=aupfich&resolved=true" -Headers $headers
Write-Output "Total resolved/fixed issues: $($closedIssues.total)"
$closedIssues.issues | Select-Object status, resolution, severity, type, @{Name="File"; Expression={($_.component -split ':')[-1]}} | Format-Table -AutoSize
