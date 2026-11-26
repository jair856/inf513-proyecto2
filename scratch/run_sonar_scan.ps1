$currentDir = (Get-Item -Path .).FullName
Write-Host "Scanning directory: $currentDir"
docker run --rm -v "${currentDir}:/usr/src" sonarsource/sonar-scanner-cli "-Dsonar.host.url=http://172.17.0.2:9000" "-Dsonar.token=sqa_e2aecfd4548d523b501451da4881e5b474c53811"
