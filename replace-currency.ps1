# PowerShell script to replace $ with currency() helper safely

$files = @(
    "resources\views\admin\reports\revenue.blade.php",
    "resources\views\admin\reports\missed-payments.blade.php",
    "resources\views\admin\reports\loan-performance.blade.php",
    "resources\views\admin\reports\index.blade.php",
    "resources\views\admin\payments\show.blade.php",
    "resources\views\admin\payments\late.blade.php",
    "resources\views\admin\payments\index.blade.php",
    "resources\views\admin\loans\show.blade.php",
    "resources\views\admin\loans\index.blade.php",
    "resources\views\admin\customers\show.blade.php"
)

foreach ($file in $files) {
    $content = Get-Content $file -Raw
    
    # Replace ${{ number_format($var, 2) }} with {{ currency($var) }}
    # This regex preserves the variable name
    $content = $content -replace '\$\{\{\s*number_format\(([^\),]+),\s*2\)\s*\}\}', '{{ currency($1) }}'
    
    Set-Content $file $content
    Write-Host "Updated: $file"
}

Write-Host "Done!"
