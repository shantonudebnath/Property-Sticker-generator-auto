<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sticker Generator</title>

<style>
body{
    margin:0;
    background:#f2f4f8;
    font-family: Arial, Helvetica, sans-serif;
    display:flex;
    align-items:center;
    justify-content:center;
    height:100vh;
}

.card{
    background:white;
    width:420px;
    padding:40px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

h2{
    margin-bottom:30px;
    color:#0a0a4a;
}

.form-group{
    margin-bottom:20px;
}

label{
    font-size:13px;
    font-weight:600;
    display:block;
    margin-bottom:6px;
}

input{
    width:100%;
    padding:10px;
    border:1px solid #ddd;
    border-radius:6px;
    font-size:14px;
}

input:focus{
    outline:none;
    border-color:#0a0a4a;
}

button{
    width:100%;
    background:#0a0a4a;
    color:white;
    padding:12px;
    border:none;
    border-radius:6px;
    font-size:15px;
    cursor:pointer;
}

button:hover{
    opacity:0.9;
}
</style>
</head>
<body>

<div class="card">
    <h2>Sticker Generator</h2>

    <form action="{{ route('sticker.preview') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Year</label>
            <input type="text" name="year" required>
        </div>

        <div class="form-group">
            <label>Start Asset No</label>
            <input type="number" name="start" required>
        </div>

        <div class="form-group">
            <label>End Asset No</label>
            <input type="number" name="end" required>
        </div>

        <button type="submit">Generate Stickers</button>
    </form>
</div>

</body>
</html>