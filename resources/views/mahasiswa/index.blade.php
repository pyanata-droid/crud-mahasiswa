<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Poppins', sans-serif;
        }

        body{
            min-height:100vh;
            background:
            linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
            url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070');
            background-size:cover;
            background-position:center;
            padding:40px;
            color:white;
        }

        .container{
            width:95%;
            margin:auto;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(12px);
            border:1px solid rgba(255,255,255,0.2);
            border-radius:25px;
            padding:35px;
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

        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:35px;
            flex-wrap:wrap;
            gap:20px;
        }

        .header h1{
            font-size:42px;
            font-weight:bold;
        }

        .header p{
            opacity:0.8;
            margin-top:5px;
        }

        .btn-tambah{
            background:linear-gradient(45deg,#00c6ff,#0072ff);
            padding:14px 22px;
            border-radius:12px;
            text-decoration:none;
            color:white;
            font-weight:bold;
            transition:0.3s;
            box-shadow:0 5px 15px rgba(0,114,255,0.4);
        }

        .btn-tambah:hover{
            transform:translateY(-3px) scale(1.03);
        }

        .card-info{
            display:flex;
            gap:20px;
            margin-bottom:30px;
            flex-wrap:wrap;
        }

        .info-box{
            flex:1;
            min-width:220px;
            background:rgba(255,255,255,0.08);
            padding:20px;
            border-radius:18px;
            border:1px solid rgba(255,255,255,0.15);
        }

        .info-box h2{
            font-size:32px;
            margin-bottom:5px;
        }

        .info-box p{
            opacity:0.8;
        }

        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:20px;
        }

        table th{
            background:rgba(255,255,255,0.15);
            padding:18px;
            font-size:17px;
        }

        table td{
            background:rgba(255,255,255,0.05);
            padding:18px;
            text-align:center;
            transition:0.3s;
        }

        table tr:hover td{
            background:rgba(255,255,255,0.12);
            transform:scale(1.01);
        }

        .btn-hapus{
            border:none;
            padding:10px 18px;
            border-radius:10px;
            background:linear-gradient(45deg,#ff416c,#ff4b2b);
            color:white;
            cursor:pointer;
            font-weight:bold;
            transition:0.3s;
        }

        .btn-hapus:hover{
            transform:scale(1.08);
            box-shadow:0 4px 15px rgba(255,75,43,0.5);
        }

        .kosong{
            padding:30px;
            text-align:center;
            font-size:18px;
        }

        @media(max-width:768px){

            .header{
                flex-direction:column;
                align-items:flex-start;
            }

            .header h1{
                font-size:30px;
            }

            table{
                font-size:14px;
            }

        }

    </style>

</head>
<body>

<div class="container">

    <div class="header">

        <div>
            <h1>🎓 Dashboard Mahasiswa</h1>
            <p>Sistem Informasi Data Mahasiswa Modern</p>
        </div>

        <a href="{{ route('mahasiswa.create') }}" class="btn-tambah">
            <i class="fa-solid fa-plus"></i> Tambah Data
        </a>

    </div>

    <div class="card-info">

        <div class="info-box">
            <h2>{{ count($mahasiswas) }}</h2>
            <p>Total Mahasiswa</p>
        </div>

        <div class="info-box">
            <h2>CRUD</h2>
            <p>Laravel Management System</p>
        </div>

        <div class="info-box">
            <h2>2026</h2>
            <p>Teknologi Web Modern</p>
        </div>

    </div>

    <table>

        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        @forelse ($mahasiswas as $mhs)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $mhs->nim }}</td>

            <td>{{ $mhs->nama }}</td>

            <td>

                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn-hapus">

                        <i class="fa-solid fa-trash"></i>

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="4" class="kosong">
                Belum ada data mahasiswa
            </td>
        </tr>

        @endforelse

    </table>

</div>

</body>
</html>