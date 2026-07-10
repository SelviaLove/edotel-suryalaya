<?php
require 'backend/database.php';
require 'vendor/autoload.php';
use Dompdf\Dompdf;

if(!isset($_GET['id'])) die("ID booking tidak ditemukan");
$id = $_GET['id'];
$booking = $conn->query("SELECT b.*, k.nomor_kamar, k.tipe FROM booking b JOIN kamar k ON b.id_kamar=k.id WHERE b.id=$id")->fetch_assoc();

$html = "
<h2>Edotel Suryalaya</h2>
<h3>Struk Booking</h3>
<table>
<tr><td>Nomor Kamar</td><td>{$booking['nomor_kamar']} - {$booking['tipe']}</td></tr>
<tr><td>Nama Tamu</td><td>{$booking['nama_tamu']}</td></tr>
<tr><td>Checkin</td><td>{$booking['checkin']}</td></tr>
<tr><td>Checkout</td><td>{$booking['checkout']}</td></tr>
<tr><td>Total Harga</td><td>Rp {$booking['total_harga']}</td></tr>
</table>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');
$dompdf->render();
$dompdf->stream("struk_booking_{$booking['id']}.pdf", ["Attachment"=>false]);
