<?php
<<<<<<< HEAD
if(isset($_GET['ids'])){
    $trains = $conn->query("SELECT *,Concat(code,' - ',`name`) as train FROM `train_list` where id in (SELECT train_id FROM `schedule_list` where delete_flag = 0 and id in (SELECT schedule_id FROM `reservation_list` where id in ({$_GET['ids']}) ) )");
    $res = $trains->fetch_all(MYSQLI_ASSOC);
    $train_fcf_arr = array_column($res,'first_class_capacity','id');
    $train_ef_arr = array_column($res,'economy_capacity','id');
    $train_arr = array_column($res,'train','id');
    $qry = $conn->query("SELECT r.*,s.code as sched_code,s.train_id from `reservation_list` r inner join `schedule_list` s on r.schedule_id = s.id where r.id in ({$_GET['ids']}) ");
    if($qry->num_rows > 0){
        $res = $qry->fetch_all(MYSQLI_ASSOC);
    }else{
        echo '<script> alert("Unkown Reservation ID(s).");location.replace("./?page=schedules") </script>';
    }
} else{
    echo '<script> alert("Reservation ID(s) is required to view this page.");location.replace("./?page=schedules") </script>';
}
$train_group = ['','First Class','Economy'];
?>
<div class="content py-5">
    <div class="card rounded-0 card-outline card-primary shadow">
        <div class="card-header rounded-0">
            <h5 class="card-title">Generated Tickets</h5>
            <div class="card-tools">
                <button class="btn btn-sm btn-flat btn-success" id="print"><i class="fa fa-print"></i> Print</button>
            </div>
        </div>
        <div class="card-body rounded-0">
            <div id="outprint" class="list-group">
                <style>
                    .logo {
                        width: 50px;
                        height: 50px;
                        object-fit: scale-down;
                        object-position: center center;
                        left: 17.33%;
                        position: relative;
                        top: -0.33em;
                        border: 1px solid black;
                        border-radius: 50% 50%;
                    }
                    .tickets{
                        border-bottom: 3px dashed
                    }
                </style>
                <?php foreach($res as $row): ?>
                <div class="list-group-item tickets py-5">
                    <div class="row align-items-center">
                        <div class="col-1 text-center">
                        </div>
                        <div class="col-12 text-center">
                            <img src="<?= validate_image($_settings->info('logo')) ?>" alt="logo" class="logo float-left">
                            <h3 class="m-0 text-center"><?= $_settings->info('name') ?></h3>
                            <h5 class="m-0 text-center">Reservation Ticket</h5>
                        </div>
                    </div>
                    <hr>
                    <div class="clear-fix my-5"></div>
                    <div class="row">
                        <div class="col-auto pr-2"><b>Schedule Code:</b></div>
                        <div class="col-auto flex-grow-1 border-bottom border-dark"><b><?= $row['sched_code'] ?></b></div>
                        <div class="col-auto pl-4 pr-2"><b>Train:</b></div>
                        <div class="col-auto flex-grow-1 border-bottom border-dark"><b><?= isset($train_arr[$row['train_id']]) ? $train_arr[$row['train_id']] : "N/A" ?></b></div>
                    </div>
                    <div class="row">
                        <div class="col-auto pr-2"><b>Schedule:</b></div>
                        <div class="col-auto flex-grow-1 border-bottom border-dark"><b><?= date("M d, Y h:i A", strtotime($row['schedule'])) ?></b></div>
                        <div class="col-auto pl-4 pr-2"><b>Seat #:</b></div>
                        <div class="col-auto flex-grow-1 border-bottom border-dark"><b><?= $row['seat_num'] ?></b></div>
                        <div class="col-auto pl-4 pr-2"><b>Group:</b></div>
                        <div class="col-auto flex-grow-1 border-bottom border-dark"><b><?= $train_group[$row['seat_type']] ?></b></div>
                    </div>
                    <div class="row">
                        <div class="col-auto pr-2"><b>Passenger Name:</b></div>
                        <div class="col-auto flex-grow-1 border-bottom border-dark"><b><?= strtoupper($row['lastname'].', '.$row['firstname'].' '.$row['middlename']) ?></b></div>
                    </div>
                    <div class="clear-fix my-5"></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
   
   $(function(){
    $('#print').click(function(){
        var _h = $("head").clone()
        var _p = $("#outprint").clone();
        var el = $("<div>");
            el.append(_h)
            el.append(_p)
        start_loader()
        var nw = window.open('','_blank','width=1000,height=720,top=100,left=100')
            nw.document.write(el.html())
            nw.document.close()
            setTimeout(() => {
                nw.print()
                setTimeout(() => {
                    nw.close()
                    end_loader();
                }, 500);
            }, 750);

    })
   })
    
</script>
=======
$rawIds = isset($_GET['ids']) ? (string)$_GET['ids'] : '';
$idParts = preg_split('/[^0-9]+/', $rawIds, -1, PREG_SPLIT_NO_EMPTY);
$ids = array_values(array_unique(array_filter(array_map('intval', $idParts), static function ($id) { return $id > 0; })));
$res = [];
if (!empty($ids)) {
    $idList = implode(',', $ids);
    $qry = $conn->query("SELECT r.*, s.code AS sched_code, s.train_id, s.route_from, s.route_to, CONCAT(t.code, ' - ', t.name) AS train_name FROM `reservation_list` r INNER JOIN `schedule_list` s ON s.id = r.schedule_id LEFT JOIN `train_list` t ON t.id = s.train_id WHERE r.id IN ({$idList}) ORDER BY r.id ASC");
    if ($qry) {
        $res = $qry->fetch_all(MYSQLI_ASSOC);
    }
}
$h = static function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
$trainGroup = [1 => 'First Class', 2 => 'Ekonomi'];
?>
<div class="kai-ticket-page">
    <?php if (empty($res)): ?>
        <span class="kai-success-badge">TIKET</span>
        <h1 class="kai-page-title mt-3">Tiket tidak ditemukan</h1>
        <p class="kai-page-subtitle">Data tiket tidak ditemukan. Silakan periksa kembali tautan tiket atau pilih jadwal untuk membuat reservasi baru.</p>
        <a href="./?page=schedules" class="kai-btn kai-btn-primary">Lihat jadwal</a>
    <?php else: ?>
        <span class="kai-success-badge"><i class="fas fa-check-circle mr-1" aria-hidden="true"></i> RESERVASI BERHASIL</span>
        <h1 class="kai-page-title mt-3">Tiket perjalanan siap dicetak</h1>
        <p class="kai-page-subtitle">Periksa kembali detail perjalanan dan data penumpang sebelum mencetak tiket.</p>

        <div class="kai-ticket-list" id="outprint">
            <?php foreach ($res as $row): ?>
                <?php
                    $passengerName = trim(strtoupper($row['lastname'] . ', ' . $row['firstname'] . ' ' . ($row['middlename'] ?? '')));
                    $journeyDate = date('d M Y', strtotime($row['schedule']));
                    $journeyTime = date('H:i', strtotime($row['schedule']));
                    $classLabel = $trainGroup[(int)$row['seat_type']] ?? 'Kelas tidak diketahui';
                ?>
                <article class="kai-ticket-card">
                    <header class="kai-ticket-header">
                        <div class="kai-ticket-brand">
                            <span class="kai-brand-mark" aria-hidden="true">
                                <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><rect x="6" y="4" width="20" height="24" rx="5" fill="#fff"/><rect x="9" y="8" width="14" height="8" rx="2" fill="#146ba8"/><rect x="8" y="19" width="16" height="3" rx="1" fill="#f26b3a"/><circle cx="11" cy="25" r="1.5" fill="#102b46"/><circle cx="21" cy="25" r="1.5" fill="#102b46"/></svg>
                            </span>
                            <span><strong>KAI Commuter</strong><small>TIKET PERJALANAN</small></span>
                        </div>
                        <span class="kai-ticket-type">RESERVATION TICKET</span>
                    </header>
                    <div class="kai-ticket-body">
                        <div class="kai-ticket-grid">
                            <div class="kai-ticket-info code">
                                <span>KODE JADWAL</span>
                                <strong><?= $h($row['sched_code']) ?></strong>
                            </div>
                            <div class="kai-ticket-info route">
                                <span>RUTE PERJALANAN</span>
                                <strong><?= $h(ucwords($row['route_from'] ?? '')) ?> → <?= $h(ucwords($row['route_to'] ?? '')) ?></strong>
                            </div>
                            <div class="kai-ticket-info">
                                <span>TANGGAL &amp; WAKTU</span>
                                <strong><?= $h($journeyDate) ?> · <?= $h($journeyTime) ?></strong>
                            </div>
                            <div class="kai-ticket-info">
                                <span>KERETA</span>
                                <strong><?= $h($row['train_name'] ?: 'KAI Commuter') ?></strong>
                            </div>
                            <div class="kai-ticket-info">
                                <span>NAMA PENUMPANG</span>
                                <strong><?= $h($passengerName) ?></strong>
                            </div>
                            <div class="kai-ticket-info">
                                <span>KELAS</span>
                                <strong><?= $h($classLabel) ?></strong>
                            </div>
                        </div>
                        <div class="kai-ticket-bottom">
                            <span class="kai-ticket-class"><?= $h(strtoupper($classLabel)) ?></span>
                            <span class="kai-note">Tarif: <?= $h(rtrim(rtrim(number_format((float)$row['fare_amount'], 2, '.', ','), '0'), '.')) ?></span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="kai-ticket-actions">
            <button type="button" class="kai-btn kai-btn-primary" id="print"><i class="fas fa-print" aria-hidden="true"></i> Cetak tiket</button>
            <a href="./?page=schedules" class="kai-btn kai-btn-outline">Kembali ke jadwal</a>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($res)): ?>
<script>
$(function(){
    $('#print').on('click', function(){
        var ticketMarkup = document.getElementById('outprint').outerHTML;
        var styleLinks = Array.from(document.querySelectorAll('link[rel="stylesheet"]'))
            .map(function(link){ return '<link rel="stylesheet" href="' + link.href + '">'; }).join('');
        var printStyle = '<style>body{margin:24px;background:#fff;font-family:Arial,sans-serif;color:#172b3d}.kai-ticket-list{display:block}.kai-ticket-card{margin:0 0 18px;border:1px solid #dce5ed;break-inside:avoid;page-break-inside:avoid}.kai-ticket-header{-webkit-print-color-adjust:exact;print-color-adjust:exact}.kai-ticket-body{padding:22px}.kai-ticket-actions{display:none!important}@page{margin:14mm}</style>';
        var win = window.open('', '_blank', 'width=1000,height=720');
        if (!win) { alert('Izinkan pop-up untuk mencetak tiket.'); return; }
        win.document.open();
        win.document.write('<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Tiket KAI Commuter</title>' + styleLinks + printStyle + '</head><body>' + ticketMarkup + '</body></html>');
        win.document.close();
        win.onload = function(){ win.focus(); win.print(); };
    });
});
</script>
<?php endif; ?>
>>>>>>> fcf929df167ec48d9a5db8298a51765086399d47
