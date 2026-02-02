$uri = "http://14.139.187.229:8081/oct/spic_730/autism/api/upload_file.php"
$filePath = "c:\Users\saira\Downloads\MyApplication5 (2)\MyApplication5\php\api\silent_fix.php"
$fileBytes = [System.IO.File]::ReadAllBytes($filePath)
$boundary = [System.Guid]::NewGuid().ToString()
$LF = "`r`n"
$body = "--$boundary$LF" +
        "Content-Disposition: form-data; name=`"file`"; filename=`"silent_fix.php`"$LF" +
        "Content-Type: application/octet-stream$LF$LF" +
        [System.Text.Encoding]::GetEncoding('iso-8859-1').GetString($fileBytes) +
        "$LF--$boundary--$LF"
try {
    $response = Invoke-RestMethod -Uri $uri -Method Post -ContentType "multipart/form-data; boundary=$boundary" -Body $body
    $response | ConvertTo-Json | Out-File "c:\Users\saira\Downloads\MyApplication5 (2)\MyApplication5\php\api\upload_res.json"
    Write-Host "UPLOAD_SUCCESS"
} catch {
    Write-Host "UPLOAD_FAILED: $_"
}
