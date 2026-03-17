<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sticker Preview</title>

<style>

body{
    margin:0;
    padding:20px;
    background:#f4f4f4;
    font-family: Arial, Helvetica, sans-serif;
}

.page{
    width:210mm;
    min-height:297mm;
    margin:auto;
    background:white;
    padding:10mm;
    box-sizing:border-box;
}

/* EXACT STICKER SIZE */
.sticker{
    width:1.6in;
    height:0.63in;
    margin:2mm;
    float:left;
    box-sizing:border-box;
    border:1px solid #ddd;
    overflow:hidden;
}

/* ORIGINAL STRUCTURE SCALED */
.tracker{
    width:100%;
    height:100%;
    display:flex;
}

/* LEFT BLOCK */
.left{
    width:32%;
    height:100%;
    padding-left:6px;
    display:flex;
    align-items:center;
    justify-content:flex-start;
}

.left img{
    height:80%;
    object-fit:contain;
}

/* RIGHT SIDE */
.right{
    width:68%;
    padding:0 8px;
    position:relative;
}

/* CODE (scaled from 36px → 9px) */
.code{
    font-size:9px;
    font-weight:800;
    color:#0a0a4a;
    letter-spacing:0.5px;
    margin-bottom:2px;
    line-height:1;
    margin-bottom:4px;
    margin-top:-3px;
}


/* BARCODE (scaled from 310px → proportional width) */
.barcode{
    margin:-3px 0;   /* equal top & bottom gap */
}

.barcode img{
    width:100%;
    height:24px;   /* actual barcode height */
    object-fit:contain;
}

/* TEXT (scaled from 20px → 5px-6px) */
.text{
    position:absolute;
    bottom:6px;   /* keep text fixed at bottom */
    left:7.5px;
    right:8px;
    font-size:6px;
    line-height:1.05;
}

@media print {
    body{
        background:white;
        padding:0;
    }
    .page{
        margin:0;
        padding:5mm;
        box-shadow:none;
    }
    .sticker{
        border:none;
    }
}

.clear{
    clear:both;
}

.top-block{
    position:absolute;
    top:8px;   /* control up-down here */
    left:8px;
    right:8px;
}

/* MODERN CENTER ACTION */
.action-wrapper{
    width:100%;
    text-align:center;
    margin:40px 0 60px;
}

.modern-print-btn{
    background:linear-gradient(135deg,#0a0a4a,#1d1d7a);
    color:white;
    border:none;
    padding:14px 40px;
    font-size:15px;
    border-radius:50px;
    cursor:pointer;
    font-weight:600;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    transition:all 0.3s ease;
}

.modern-print-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(0,0,0,0.2);
}

@media print{
    .action-wrapper{
        display:none;
    }
}


</style>
</head>
<body>

<div class="page">

@foreach($codes as $code)

@php
    $barcodeValue = str_replace('-', '', $code);
    $barcodePNG = \Milon\Barcode\Facades\DNS1DFacade::getBarcodePNG($barcodeValue, 'C128', 2, 50);
@endphp

<div class="sticker">

    <div class="tracker">

        <div class="left">
            <img src="{{ asset('logo.png') }}">
        </div>

        <div class="right">

            <div class="top-block">
    <div class="code">
        {{ $code }}
    </div>

    <div class="barcode">
        <img src="data:image/png;base64,{{ $barcodePNG }}">
    </div>
</div>

<div class="text">
    Shantonu Ltd<br>
    Tracked Property
</div>

        </div>

    </div>

</div>

@endforeach

<div style="clear:both;"></div>

</div>

<div class="action-wrapper">
    <button class="modern-print-btn" onclick="window.print()">
        🖨 Print Stickers
    </button>
</div>

</body>
</html>