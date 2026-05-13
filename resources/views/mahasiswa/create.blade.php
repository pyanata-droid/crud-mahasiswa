<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Mahasiswa</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:
            linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
            url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070');

            background-size:cover;
            background-position:center;
            padding:20px;
        }

        .container{
            width:450px;
            background:rgba(255,255,255,0.1);
            backdrop-filter:blur(12px);
            border:1px solid rgba(255,255,255,0.2);
            border-radius:25px;
            padding:35px;
            color:white;
            box-shadow:0 8px 32px rgba(0,0,0,0.4);
            animation:fade 1s ease;
        }

        @keyframes fade{
            from{
                opacity:0;
                transform:translateY(20px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        h1{
            text-align:center;
            margin-bottom:30px;
            font-size:32px;
        }

        .input-box{
            margin-bottom:20px;
        }

        .input-box label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
        }

        .input-box input{
            width:100%;
            padding:14px;
            border:none;
            outline:none;
            border-radius:12px;
            background:rgba(255,255,255,0.15);
            color:white;
            font-size:15px;
        }

        .input-box input::placeholder{
            color:#ddd;
        }

        .btn{
            width:100%;
            padding:14px;
            border:none;
            border-radius:12px;
            background:linear-gradient(45deg,#00c6ff,#0072ff);
            color:white;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
            margin-top:10px;
        }

        .btn:hover{
            transform:scale(1.03);
            box-shadow:0 4px 15px rgba(0,114,255,0.5);
        }

        .kembali{
            display:inline-block;
            margin-bottom:20px;
            text-decoration:none;
            color:white;
            opacity:0.8;
        }

        .kembali:hover{
            opacity:1;
        }

    </style>

</head>
<body>

<div class="container">

    <a href="{{ route('mahasiswa.index') }}" class="kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>

    <h1>🎓 Tambah Mahasiswa</h1>

    <form action="{{ route('mahasiswa.store') }}" method="POST">

        @csrf

        <div class="input-box">
            <label>NIM</label>
            <input type="text" name="nim" placeholder="Masukkan NIM">
        </div>

        <div class="input-box">
            <label>Nama</label>
            <input type="text" name="nama" placeholder="Masukkan Nama">
        </div>

        <div class="input-box">
            <label>Jurusan</label>
            <input type="text" name="jurusan" placeholder="Masukkan Jurusan">
        </div>

        <div class="input-box">
            <label>Asal Provinsi</label>
            <input type="text" name="asal_provinsi" placeholder="Masukkan Asal Provinsi">
        </div>

        <button type="submit" class="btn">

            <i class="fa-solid fa-floppy-disk"></i>

            Simpan Data

        </button>

    </form>

</div>

</body>
</html>