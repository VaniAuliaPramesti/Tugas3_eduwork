<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('asset_css/style.css') }}">
    <title>Portofolio</title>
</head>
<body>
    <div>
        <ul class="list">
            <li class="li">Brand</li>
            <li class="li2">Header</li>
            <li class="li2">Biodata</li>
            <li class="li2">Portofolio</li>
        </ul>
    </div>
    <div>
        <table style="margin-top: 11px; width:100%;">
            <tr style="border: 2px solid black;" align="center">
                <td style="width: 60%; padding:5px">
                    <h2 style="text-align: center; font-family:Arial;">Selamat Datang di Website Saya</h2>
                    <p style="text-align: center; font-family:Arial;">Ini adalah contoh header dengan dua kolom. Kolom kiri berisi teks seperti ini</p>
                    <button style="display: inline-block;background-color:blue;color:white;font-family:Arial;padding:7px;border-radius:7px;border:none;cursor: pointer;" type="button" onclick="alert('Tombol diklik')" align="center">Pelajari Lebih Lanjut</button>
                </td>
                <td style="background-color:#DED587; margin-top: 20px; border-radius:10px;padding:5px;box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2)" align="center">
                    <img style="height: 300px;" src="pictures/foto.png" alt="foto diri">
                </td>
            </tr>
        </table>
    </div>
    <hr>
    <div style="padding-top: 30px">
        <h1 style="text-align: center; color:blue;opacity:0.7; font-family:Arial;">About Me</h1>
        <p style="text-align: center; font-family:Arial;">A brief introduction about myself</p>
    </div>
    <div>
        <table style="width: 100%;border-spacing:11px;">
            <tr style="background-color:rgb(244, 239, 239);font-family:Arial;">
                <th style="color: blue; opacity:0.7;text-align:center;padding:10px;border-collapse:collapse;border-radius:7px">Full Name: <span style="color: black">Vani Aulia Pramesti</span></th>
                <th style="color: blue; opacity:0.7;text-align:center;padding:10px;border-collapse:collapse;border-radius:7px">Education: <span style="color: black">Sarjana Komputer</span></th>
                <th style="color: blue; opacity:0.7;text-align:center;padding:10px;border-collapse:collapse;border-radius:7px">Pekerjaan: <span style="color: black">Backend Developer</span></th>
            </tr>
            <tr style="background-color:rgb(244, 239, 239);font-family:Arial;">
                <th style="color: blue; opacity:0.7;text-align:center;padding:10px;border-collapse:collapse;border-radius:7px">Contact: <span style="color: black">vanipramesti@gmail.com</span></th>
                <th style="color: blue; opacity:0.7;text-align:center;padding:10px;border-collapse:collapse;border-radius:7px">Hobi: <span style="color: black">Olahraga</span></th>
                <th style="color: blue; opacity:0.7;text-align:center;padding:10px;border-collapse:collapseborder-radius:7px">Alamat: <span style="color: black">Semarang</span></th>
            </tr>
        </table>
    </div>
    <hr>
    <div style="padding-top: 20px">
       <h1 style="text-align: center; color:blue;opacity:0.7; font-family:Arial;">Portofolio</h1>
        <table style="border-spacing:12px;width:100%" align="center">
            <tr style="width:100%;">
                <td style="border: 1px solid rgb(235, 229, 229); box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);width:30%;border-radius:7px"" align="center">
                    <img src="pictures/porto1.jpg" alt="portofolio" style="width: 70%">
                    <h3 style="text-align: center">Portofolio I</h3>
                    <p style="text-align: center">Ini merupakan Tugas Akhir Kuliah</p>
                </td>
                <td style="border: 1px solid rgb(235, 229, 229);width:30%;box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);border-radius:7px" align="center">
                    <img src="pictures/porto2.png" alt="portofolio" style="width: 50%">
                    <h3 style="text-align: center">Portofolio II</h3>
                    <p style="text-align: center">Ini merupakan Tugas Akhir Kuliah</p>
                </td>
                <td style="border: 1px solid rgb(235, 229, 229); box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);width:30%;border-radius:7px" align="center">
                    <img src="pictures/porto3.png" alt="portofolio" style="width: 50%">
                    <h3 style="text-align: center">Portofolio II</h3>
                    <p style="text-align: center">Ini merupakan Tugas Akhir Kuliah</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>