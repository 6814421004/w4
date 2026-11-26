<?php
$pageTitle = "w04-bio";
include 'includes/header.php';
include 'includes/navbar.php';

$user = "Kidsada Mahawong";
$program = "Information Technology";
$myURL = "https://Kidsada.rbru.ac.th/";

$expected_grade = array(
    array('code' => '9023021-54', 'grade' => 'A+'),
    array('code' => '0265011-65', 'grade' => 'A'),
    array('code' => '0165007-65', 'grade' => 'B'),
    array('code' => '9022132-65', 'grade' => 'A'),
    array('code' => '9023121-55', 'grade' => 'B+')
);
?>

<div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-slate-100 py-10 px-4">
    <div class="max-w-5xl mx-auto space-y-6">

        <!-- การ์ดข้อมูล Server -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-6 shadow-xl">
            <h2 class="text-lg font-semibold text-indigo-400 mb-3">Server Information</h2>
            <div class="space-y-1.5 text-sm text-slate-300 break-all">
                <p><span class="font-medium text-slate-100">User Agent:</span> <?= htmlspecialchars($_SERVER["HTTP_USER_AGENT"] ?? '-') ?></p>
                <p><span class="font-medium text-slate-100">Host:</span> <?= htmlspecialchars($_SERVER["HTTP_HOST"] ?? '-') ?></p>
                <p><span class="font-medium text-slate-100">SERVER_SOFTWARE:</span> <?= htmlspecialchars($_SERVER["SERVER_SOFTWARE"] ?? '-') ?></p>
                <p><span class="font-medium text-slate-100">SCRIPT_FILENAME:</span> <?= htmlspecialchars($_SERVER["SCRIPT_FILENAME"] ?? '-') ?></p>
            </div>
        </div>

        <!-- การ์ดข้อมูลส่วนตัวและตารางเกรด -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h2 class="text-2xl font-bold text-white"><?= htmlspecialchars($user) ?></h2>
                <p class="text-indigo-300 mt-1">Program: <?= htmlspecialchars($program) ?></p>
                <p class="text-sm text-slate-400 mt-1">
                    URL:
                    <a href="<?= htmlspecialchars($myURL) ?>" target="_blank" class="text-cyan-400 hover:underline">
                        <?= htmlspecialchars($myURL) ?>
                    </a>
                </p>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-white mb-3">Expected Grade</h3>
                <div class="overflow-x-auto rounded-xl border border-slate-800">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-indigo-950/80 text-indigo-200 text-sm uppercase tracking-wider">
                                <th class="py-3 px-4 border-b border-slate-800">ลำดับ</th>
                                <th class="py-3 px-4 border-b border-slate-800">รหัสวิชา</th>
                                <th class="py-3 px-4 border-b border-slate-800 text-center">เกรดที่คาดหวัง</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 text-sm">
                            <?php foreach ($expected_grade as $index => $item): ?>
                                <?php $gradeValue = htmlspecialchars(trim($item['grade'])); ?>
                                <tr class="hover:bg-slate-800/50 transition-colors">
                                    <td class="py-3 px-4 text-slate-400"><?= $index + 1 ?></td>
                                    <td class="py-3 px-4 font-medium text-slate-100"><?= htmlspecialchars(trim($item['code'])) ?></td>
                                    <td class="py-3 px-4 text-center">
                                        <?php if (in_array($gradeValue, ['A', 'A+'], true)): ?>
                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                                                <?= $gradeValue ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-slate-200 font-medium"><?= $gradeValue ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>