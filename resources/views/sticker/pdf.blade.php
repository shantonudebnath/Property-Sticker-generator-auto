<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>

/* REMOVE ALL DEFAULT MARGINS */
@page {
    margin: 5mm;
}

body{
    margin:0;
    padding:0;
    background:#ffffff;
    font-family: Arial, Helvetica, sans-serif;
}

/* GRID CONTAINER */
.page{
    width:100%;
    font-size:0; /* remove inline-block spacing */
}

/* EXACT STICKER SIZE */
.sticker{
    width:1.8in;
    height:0.63in;
    display:inline-block;
    margin:2mm; /* 2mm gap */
    background:#ffffff;
    overflow:hidden;
    vertical-align:top;
    font-size:8px;
}

/* INNER FLEX LAYOUT */
.inner{
    display:flex;
    height:100%;
}

/* LEFT SIDE (LOGO AREA) */
.left{
    width:32%;
    display:flex;
    align-items:center;
    justify-content:center;
    padding-left:2px;
}

.left img{
    width:100%;
    height:100%;
    object-fit:contain;
}

/* RIGHT SIDE */
.right{
    width:68%;
    padding:2px 3px 0 4px;
    box-sizing:border-box;
}

/* CODE TEXT */
.code{
    font-size:8px;
    font-weight:bold;
    color:#0a0a4a;
    line-height:1;
}

/* BARCODE */
.barcode{
    margin-top:2px;
    margin-bottom:2px;
}

/* COMPANY TEXT */
.text{
    font-size:6px;
    color:#0a0a4a;
    line-height:1.05;
}

</style>
</head>
<body>

<div class="page">

@foreach($codes as $code)

    <div class="sticker">
        <div class="inner">

            <div class="left">
                <img src="{{ public_path('logo.png') }}">
            </div>

            <div class="right">

                <div class="code">
                    {{ $code }}
                </div>

                <div class="barcode">
                    {!! DNS1D::getBarcodeHTML($code, 'C128', 1.2, 22) !!}
                </div>

                <div class="text">
                    Brandsquare Limited<br>
                    Tracked Property
                </div>

            </div>

        </div>
    </div>

@endforeach

</div>

</body>
</html>