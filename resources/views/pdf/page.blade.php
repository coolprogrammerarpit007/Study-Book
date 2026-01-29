<!DOCTYPE html>
<html>
<head>
<style>
@page { margin: 0; }
body { margin: 0; font-family: Arial, sans-serif;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale; }

.page {
    width: 210mm;
    height: 297mm;
    padding: 25mm 20mm;
    box-sizing: border-box;
    position: relative;
    font-size: 12.5pt;
    line-height: 1.55;
    color: #111;
}

.header {
    position: absolute;
    top: 10mm;
    width: 100%;
    text-align: center;
    font-size: 10pt;
    font-weight: bold;
}

.footer {
    position: absolute;
    bottom: 10mm;
    width: 100%;
    text-align: center;
    font-size: 9pt;
}

.watermark {
    position: absolute;
    top: 45%;
    left: 10%;
    font-size: 48pt;
    color: rgba(0,0,0,0.07);
    transform: rotate(-30deg);
}

.content {
    font-size: 12pt;
    line-height: 1.5;
}

p {
    margin-bottom: 10px;
}

h1, h2, h3 {
    margin-top: 18px;
    margin-bottom: 10px;
}
</style>
</head>
<body>
<div class="page">
    <div class="header">MY COMPANY NAME</div>

    <div class="watermark">{{ $watermark }}</div>

    <div class="content">
        {!! $content !!}
    </div>

    <div class="footer">
    © MY COMPANY — Page {{ $pageNumber }}
    </div>

</div>
</body>
</html>
