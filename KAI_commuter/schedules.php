<<<<<<< HEAD
<?php 
$date = isset($_GET['date']) ? date("Y-m-d", strtotime($_GET['date'])) : "";
$time = isset($_GET['time']) ? date("H:i", strtotime($_GET['time'])) : "";
?>
<div class="content py-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card card-outline card-primary rounded-0 shadow">
                <div class="card-body">
                    
                    <div class="callout border-primary rounded-0 shadow">
                        <fieldset>
                            <legend class="text-muted">Find Schedule</legend>
                            <form action="" id="filter-schedule">
                                <div class="row align-items-end">
                                    <div class="col-md-3 col-sm-4">
                                        <label for="date" class="control-label">Desired Date</label>
                                        <input type="date" name="date" id="date" class="form-control form-control-sm rounded-0" value="<?= $date ?>" required>
                                    </div>
                                    <div class="col-md-3 col-sm-4">
                                        <label for="time" class="control-label">Desired Time</label>
                                        <input type="time" name="time" id="time" class="form-control form-control-sm rounded-0" value="<?= $time ?>" required>
                                    </div>
                                    <div class="col-md-3 col-sm-4">
                                        <button class="btn btn-flat btn-primary"><i class="fa fa-search"></i> Search</button>
                                    </div>
                                </div>
                            </form>
                        </fieldset>
                    </div>
                    <hr>
                    <table class="table table-hover table-striped table-bordered">
                        <colgroup>
                            <col width="15%">
                            <col width="15%">
                            <col width="20%">
                            <col width="20%">
                            <col width="20%">
                            <col width="10%">
                        </colgroup>
                        <thead>
                            <tr class="bg-gradient-primary text-light">
                                <th>Code</th>
                                <th>Schedule</th>
                                <th>Route</th>
                                <th>Train</th>
                                <th>Slot/Rate</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                // Schedule List Dynamic where clause
                                $swhere = "";
                                if(!empty($date) && !empty($time)){
                                    $swhere = " and ((`type` = 1 and time(time_schedule) BETWEEN '".(date('H:i',strtotime($date." ".$time." -2 hours")))."' and '".(date('H:i',strtotime($date." ".$time." +2 hours")))."' ) or (`type` = 2 and date(date_schedule) = '{$date}' and time(time_schedule) BETWEEN '".(date('H:i',strtotime($date." ".$time." -2 hours")))."' and '".(date('H:i',strtotime($date." ".$time." +2 hours")))."' ))" ;
                                }
                                $i = 1;
                                $reservations = $conn->query("SELECT * FROM `reservation_list` where schedule_id in (SELECT id FROM `schedule_list` where delete_flag = 0 {$swhere}) ");
                                while($row = $reservations->fetch_assoc()){
                                    if(!isset($reserve[$row['schedule_id']][$row['seat_type']])) $reserve[$row['schedule_id']][$row['seat_type']] = 0;
                                    $reserve[$row['schedule_id']][$row['seat_type']] += 1;
                                }
                                $trains = $conn->query("SELECT *,Concat(code,' - ',`name`) as train FROM `train_list` where id in (SELECT train_id FROM `schedule_list` where delete_flag = 0 {$swhere})");
                                $res = $trains->fetch_all(MYSQLI_ASSOC);
                                $train_fcf_arr = array_column($res,'first_class_capacity','id');
                                $train_ef_arr = array_column($res,'economy_capacity','id');
                                $train_arr = array_column($res,'train','id');
                                $qry = $conn->query("SELECT * from `schedule_list` where delete_flag = 0 {$swhere} order by unix_timestamp(`date_created`) asc ");
                                while($row = $qry->fetch_assoc()):
                                    $fc_capacity = isset($train_fcf_arr[$row['train_id']]) ? $train_fcf_arr[$row['train_id']] : 0;
                                    $e_capacity = isset($train_ef_arr[$row['train_id']]) ? $train_ef_arr[$row['train_id']] : 0;
                                    $fc_reserve = isset($reserve[$row['id']][1]) ? $reserve[$row['id']][1] : 0;
                                    $e_reserve = isset($reserve[$row['id']][2]) ? $reserve[$row['id']][2] : 0;
                                    $fc_slot = $fc_capacity - $fc_reserve;
                                    $e_slot = $e_capacity - $e_reserve;
                            ?>
                                <tr>
                                    <td class="text-center px-1"><?= $row['code'] ?></td>
                                    <td class="px-0">
                                        <?php if($row['type'] == 1): ?>
                                        <div class="px-1 border-bottom"><span class="text-muted fa fa-calendar"></span> Everyday</div>
                                        <?php else: ?>
                                        <div class="px-1 border-bottom"><span class="text-muted fa fa-calendar-day"></span> <?= date("M d, Y",strtotime($row['date_schedule'])) ?></div>
                                        <?php endif; ?>
                                        <div class="px-1"><span class="text-muted fa fa-clock"></span> <?= date("h:i A",strtotime($row['time_schedule'])) ?></div>
                                    </td>
                                    <td class="px-0">
                                        <div class="px-1 border-bottom"><span class="text-muted">From:</span> <b><?= $row['route_from'] ?></b></div>
                                        <div class="px-1"><span class="text-muted">To:</span> <b><?= $row['route_to'] ?></b></div>
                                    </td>
                                    <td class="px-1"><?php echo isset($train_arr[$row['train_id']]) ? $train_arr[$row['train_id']] : "N/A" ?></td>
                                    <td class="px-0">
                                        <div class="px-1 border-bottom"><span class="text-muted">First Class:</span> <span class="text-muted fa fa-user"></span> <b><?= $row['type'] == 1 ? "<i class='fa fa-question' title='Slot depends to the date you desire.'></i>" : number_format($fc_slot) ?></b> <span class="text-muted ml-2 fa fa-tag"></span> <b><?= rtrim(number_format($row['first_class_fare'],2),'.') ?></b></div>
                                        <div class="px-1"><span class="text-muted">Economy:</span> <span class="text-muted fa fa-user"></span> <b><?= $row['type'] == 1 ? "<i class='fa fa-question' title='Slot depends to the date you desire.'></i>" : number_format($e_slot) ?></b> <span class="text-muted ml-2 fa fa-tag"></span> <b><?= rtrim(number_format($row['economy_fare'],2),'.') ?></b></div>
                                    </td>
                                    <td class="px-1" align="center">
                                        <a href="./?page=reserve&sid=<?= $row['id'] ?>" class="btn btn-flat btn-primary btn-sm" >Book <i class="fa fa-angle-right"></i></a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(function(){
        $('#filter-schedule').submit(function(e){
            e.preventDefault();
            location.href = "./?page=schedules&"+$(this).serialize();
        })
    })
</script>
=======
<?php
// Filter jadwal berdasarkan tanggal pilihan dan, bila diisi, rentang waktu sekitar 2 jam.
$today = date('Y-m-d');
$dateInput = isset($_GET['date']) ? trim((string)$_GET['date']) : $today;
$dateObject = DateTime::createFromFormat('Y-m-d', $dateInput);
$date = ($dateObject && $dateObject->format('Y-m-d') === $dateInput) ? $dateInput : $today;
$timeInput = isset($_GET['time']) ? trim((string)$_GET['time']) : '';
$time = (preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $timeInput)) ? $timeInput : '';
$dateEsc = $conn->real_escape_string($date);
$swhere = " AND ((`type` = 1) OR (`type` = 2 AND `date_schedule` = '{$dateEsc}'))";
if ($time !== '') {
    $center = strtotime($date . ' ' . $time);
    $from = date('H:i:s', $center - (2 * 60 * 60));
    $to = date('H:i:s', $center + (2 * 60 * 60));
    $fromEsc = $conn->real_escape_string($from);
    $toEsc = $conn->real_escape_string($to);
    if ($from > $to) {
        $timeWhere = "(TIME(`time_schedule`) >= '{$fromEsc}' OR TIME(`time_schedule`) <= '{$toEsc}')";
    } else {
        $timeWhere = "TIME(`time_schedule`) BETWEEN '{$fromEsc}' AND '{$toEsc}'";
    }
    $swhere .= " AND {$timeWhere}";
}

$reserve = [];
$reservations = $conn->query("SELECT schedule_id, seat_type, COUNT(*) AS total FROM `reservation_list` WHERE DATE(`schedule`) = '{$dateEsc}' GROUP BY schedule_id, seat_type");
if ($reservations) {
    while ($reservation = $reservations->fetch_assoc()) {
        $reserve[(int)$reservation['schedule_id']][(int)$reservation['seat_type']] = (int)$reservation['total'];
    }
}

$trainMap = [];
$trainQry = $conn->query("SELECT t.id, t.code, t.name, t.first_class_capacity, t.economy_capacity, CONCAT(t.code, ' - ', t.name) AS train FROM `train_list` t WHERE t.id IN (SELECT train_id FROM `schedule_list` WHERE delete_flag = 0 {$swhere})");
if ($trainQry) {
    while ($train = $trainQry->fetch_assoc()) {
        $trainMap[(int)$train['id']] = $train;
    }
}

$schedules = [];
$qry = $conn->query("SELECT * FROM `schedule_list` WHERE delete_flag = 0 {$swhere} ORDER BY TIME(`time_schedule`) ASC");
if ($qry) {
    while ($row = $qry->fetch_assoc()) {
        $train = $trainMap[(int)$row['train_id']] ?? null;
        $firstCapacity = $train ? (int)$train['first_class_capacity'] : 0;
        $economyCapacity = $train ? (int)$train['economy_capacity'] : 0;
        $row['train_name'] = $train ? $train['train'] : 'Kereta tidak tersedia';
        $row['first_slot'] = max(0, $firstCapacity - ($reserve[(int)$row['id']][1] ?? 0));
        $row['economy_slot'] = max(0, $economyCapacity - ($reserve[(int)$row['id']][2] ?? 0));
        $row['journey_date'] = ($row['type'] == 1) ? $date : $row['date_schedule'];
        $schedules[] = $row;
    }
}
$h = static function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
$money = static function ($value) { return rtrim(rtrim(number_format((float)$value, 2, '.', ','), '0'), '.'); };
?>
<div class="kai-inner-page">
    <p class="kai-page-kicker">PENCARIAN PERJALANAN</p>
    <h1 class="kai-page-title">Jadwal perjalanan</h1>
    <p class="kai-page-subtitle">Pilih jadwal yang sesuai. Rute, waktu, kereta, kelas, tarif, dan kapasitas ditampilkan pada hasil pencarian.</p>

    <form class="kai-panel kai-filter-panel" id="filter-schedule" method="get" action="">
        <input type="hidden" name="page" value="schedules">
        <div class="kai-field">
            <label for="schedule-date">Tanggal perjalanan</label>
            <input class="kai-input" type="date" name="date" id="schedule-date" value="<?= $h($date) ?>" min="<?= $h($today) ?>" required>
        </div>
        <div class="kai-field">
            <label for="schedule-time">Waktu keberangkatan</label>
            <select class="kai-select" name="time" id="schedule-time">
                <option value="" <?= $time === '' ? 'selected' : '' ?>>Semua waktu</option>
                <?php foreach (['06:00'=>'Pagi · sekitar 06.00','09:00'=>'Pagi · sekitar 09.00','12:00'=>'Siang · sekitar 12.00','15:00'=>'Sore · sekitar 15.00','18:00'=>'Malam · sekitar 18.00'] as $value => $label): ?>
                    <option value="<?= $h($value) ?>" <?= $time === $value ? 'selected' : '' ?>><?= $h($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="kai-btn kai-btn-primary" type="submit">Tampilkan jadwal <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
    </form>

    <div class="kai-results-head">
        <div>
            <h2>JADWAL YANG TERSEDIA</h2>
            <p><?= count($schedules) ?> jadwal ditemukan untuk <?= $h(date('d F Y', strtotime($date))) ?><?= $time !== '' ? ' · sekitar pukul ' . $h($time) : '' ?></p>
        </div>
    </div>

    <?php if (empty($schedules)): ?>
        <div class="kai-empty-state">
            <i class="far fa-calendar-times fa-2x mb-2" aria-hidden="true"></i>
            <div><strong>Belum ada jadwal pada pilihan ini.</strong></div>
            <div>Silakan pilih tanggal atau waktu keberangkatan yang berbeda.</div>
        </div>
    <?php else: ?>
        <div class="kai-schedule-list">
            <?php foreach ($schedules as $row): ?>
                <?php
                    $timeLabel = date('H:i', strtotime($row['time_schedule']));
                    $typeLabel = ((int)$row['type'] === 1) ? 'Setiap hari' : date('d M Y', strtotime($row['date_schedule']));
                    $fromLabel = ucwords((string)$row['route_from']);
                    $toLabel = ucwords((string)$row['route_to']);
                ?>
                <article class="kai-schedule-card">
                    <div class="kai-schedule-meta">
                        <span class="kai-code-badge"><?= $h($row['code']) ?></span>
                        <strong class="kai-schedule-time"><?= $h($timeLabel) ?></strong>
                        <span class="kai-schedule-type"><?= $h($typeLabel) ?></span>
                    </div>
                    <div class="kai-schedule-route">
                        <h3 class="kai-route-main"><?= $h($fromLabel) ?> <span class="route-arrow">→</span> <?= $h($toLabel) ?></h3>
                        <p class="kai-route-train"><?= $h($row['train_name']) ?></p>
                        <div class="kai-route-fares">
                            <span class="kai-fare-chip">Ekonomi · <?= $h($money($row['economy_fare'])) ?></span>
                            <span class="kai-fare-chip orange">First Class · <?= $h($money($row['first_class_fare'])) ?></span>
                        </div>
                    </div>
                    <div class="kai-schedule-action">
                        <a href="./?page=reserve&amp;sid=<?= (int)$row['id'] ?>" class="kai-btn kai-btn-primary">Pilih jadwal</a>
                        <span class="kai-slot-note">Sisa kursi dihitung untuk tanggal pilihan</span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
>>>>>>> fcf929df167ec48d9a5db8298a51765086399d47
