# ResearchWebApp speed test (RQ3) - runs on your own computer only.
$Base     = "http://localhost/ResearchWebApp"
$Email    = "student@example.com"
$Password = "password123"
$Warmup   = 30
$Runs     = 300

$pages = @(
  @{ Name = "search";   Baseline = "$Base/vulnerable/search.php?q=student";   Hardened = "$Base/search.php?q=student" },
  @{ Name = "comments"; Baseline = "$Base/vulnerable/comments.php";           Hardened = "$Base/comments.php" }
)

$login = Invoke-WebRequest "$Base/login.php" -SessionVariable s -UseBasicParsing
$token = [regex]::Match($login.Content, 'name="csrf_token" value="([^"]+)"').Groups[1].Value
Invoke-WebRequest "$Base/login.php" -Method Post -WebSession $s -UseBasicParsing `
  -Body @{ csrf_token = $token; email = $Email; password = $Password } -MaximumRedirection 5 | Out-Null

function Time-Request($url) {
  $sw = [System.Diagnostics.Stopwatch]::StartNew()
  $r = Invoke-WebRequest $url -WebSession $s -UseBasicParsing
  $sw.Stop()
  return @{ ms = $sw.Elapsed.TotalMilliseconds; status = $r.StatusCode }
}

$rows = @()
foreach ($p in $pages) {
  Write-Host "Warming up: $($p.Name)"
  for ($i = 0; $i -lt $Warmup; $i++) { Time-Request $p.Baseline | Out-Null; Time-Request $p.Hardened | Out-Null }
  Write-Host "Timing: $($p.Name) ($Runs runs per version)"
  for ($i = 1; $i -le $Runs; $i++) {
    foreach ($v in @("baseline","hardened")) {
      $url = if ($v -eq "baseline") { $p.Baseline } else { $p.Hardened }
      $t = Time-Request $url
      $rows += [pscustomobject]@{ page = $p.Name; version = $v; run = $i; ms = [math]::Round($t.ms, 3); status = $t.status }
    }
  }
}

$rows | Export-Csv -NoTypeInformation -Path "speed_results.csv"

function Median($xs) { $a = $xs | Sort-Object; $n = $a.Count; if ($n % 2) { $a[[int][math]::Floor($n/2)] } else { ($a[$n/2-1] + $a[$n/2]) / 2 } }
function Q($xs, $q) { $a = $xs | Sort-Object; $a[[int][math]::Floor(($a.Count - 1) * $q)] }

Write-Host "`nSummary (milliseconds)"
foreach ($g in ($rows | Group-Object page, version)) {
  $ms = $g.Group.ms
  "{0,-22} median={1,8:N2}  Q1={2,8:N2}  Q3={3,8:N2}  n={4}" -f $g.Name, (Median $ms), (Q $ms 0.25), (Q $ms 0.75), $ms.Count
}
Write-Host "`nDone. Send speed_results.csv for analysis."