$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $PSScriptRoot
$token = if ($env:SONAR_TOKEN) { $env:SONAR_TOKEN } else { 'sqa_e2aecfd4548d523b501451da4881e5b474c53811' }

docker info *> $null
if ($LASTEXITCODE -ne 0) {
    throw 'Docker Desktop no está en ejecución. Ábrelo e intenta nuevamente.'
}

$running = (docker inspect sonarqube --format '{{.State.Running}}' 2>$null)
if ($LASTEXITCODE -ne 0) {
    throw "No existe el contenedor 'sonarqube'."
}

if ($running.Trim() -ne 'true') {
    Write-Host 'Iniciando contenedor sonarqube...'
    docker start sonarqube | Out-Null
}

$deadline = (Get-Date).AddSeconds(120)
$ready = $false
while ((Get-Date) -lt $deadline) {
    try {
        $sys = Invoke-RestMethod -Uri 'http://localhost:9000/api/system/status' -TimeoutSec 5
        if ($sys.status -eq 'UP') {
            $ready = $true
            break
        }
    } catch {
        # Esperar a que SonarQube termine de iniciar
    }
    Start-Sleep -Seconds 3
}

if (-not $ready) {
    throw 'SonarQube no respondió UP en http://localhost:9000 dentro de 120 segundos.'
}

$sonarIp = (docker inspect sonarqube --format '{{.NetworkSettings.Networks.bridge.IPAddress}}').Trim()
$sonarUrl = if ($sonarIp) { "http://${sonarIp}:9000" } else { 'http://host.docker.internal:9000' }

Write-Host "Scanning directory: $projectRoot -> $sonarUrl"
docker run --rm --add-host=host.docker.internal:host-gateway -v "${projectRoot}:/usr/src" sonarsource/sonar-scanner-cli "-Dsonar.host.url=$sonarUrl" "-Dsonar.token=$token"
if ($LASTEXITCODE -ne 0) {
    exit $LASTEXITCODE
}
