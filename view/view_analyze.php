<?php
$question_stat = null;
if (isset($_POST['question_stat'])) {
    foreach ($questions as $q) {
        if ($q->id == $_POST['question_stat']) {
            $question_stat = $q;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Analyze</title>
    <meta charset="UTF-8">
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="css/form.css" rel="stylesheet" type="text/css"/>
</head>
<body class="bg-dark">

<header>
    <div class="py-3 position-relative" style="border-bottom: 1px solid grey;">
        <a href="form/manage/<?=$form->id?>/<?=$save_search?>">
            <button type="button" style="background: transparent; border: none;">
                <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                    <span class="text-primary material-symbols-outlined">arrow_back</span>
                </div>
            </button>
        </a>
    </div>
</header>

<div class="container-form bg-dark text-white">
    <h3 class="text-white p-3">Statistics of form "<?= htmlspecialchars($form->title) ?>":</h3>

    <form action="form/analyze_question" method="post" id="analyzeForm">
        <input type="hidden" name="id_form" value="<?=$form->id?>">
        <input type="hidden" name="save_search" value="<?=$save_search?>">
        <div class="input-group mb-3 p-3">
            <select id="question-select" name="question_stat" class="bg-dark text-white form-control" style="border: 1px solid grey;" required>
                <option value="">-Question-</option>
                <?php foreach ($questions as $question): ?>
                    <option value="<?= htmlspecialchars($question->id, ENT_QUOTES) ?>" <?= ($question_stat && $question->id == $question_stat->id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($question->title) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <!-- bouton caché si JS activé -->
            <button type="submit" class="bg-primary btn btn-outline-secondary js-hide-when-js-enabled">
                <span class="text-white align-middle material-symbols-outlined">visibility</span>
            </button>
        </div>
    </form>

    <?php if ($question_stat):
        $values = array_column($answers, 'value');
        $occurences = array_count_values($values);
        $totalResponses = count($values);
        ?>
        <table class="table table-dark mx-auto" style="width:97%">
            <thead>
            <tr>
                <th scope="col">Value</th>
                <th scope="col">Count</th>
                <th scope="col">Ratio</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($occurences as $value => $count):
                $ratio = (int)(($count / $totalResponses) * 100);
                ?>
                <tr>
                    <th scope="row"><?= htmlspecialchars($value) ?></th>
                    <td><?= $count ?></td>
                    <td><?= $ratio ?>%</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="mt-2 mx-auto w-100 w-md-75 w-xl-50" style="max-width: 600px;">
            <canvas id="resultsChart" width="600" height="600"></canvas>
        </div>

        <script>
            // Injecte les données PHP dans JS
            const chartLabels = <?= json_encode(array_keys($occurences)) ?>;
            const chartData = <?= json_encode(array_map(function($count) use ($totalResponses) {
                return round(($count / $totalResponses) * 100, 2);
            }, array_values($occurences))) ?>;
        </script>
    <?php else: ?>
        <script>
            const chartLabels = null;
            const chartData = null;
        </script>
    <?php endif; ?>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.js-hide-when-js-enabled').forEach(el => el.style.display = 'none');

        const select = document.getElementById('question-select');
        if (select) {
            select.addEventListener('change', function () {
                this.form.submit();
            });
        }

        if (chartLabels && chartData) {
            const ctx = document.getElementById('resultsChart').getContext('2d');
            const data = {
                labels: chartLabels,
                datasets: [{
                    label: 'Répartition (%)',
                    data: chartData,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)',
                        'rgba(201, 203, 207, 0.7)'
                    ],
                    borderColor: 'white',
                    borderWidth: 2
                }]
            };
            const config = {
                type: 'pie',
                data: data,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Répartition des réponses'
                        }
                    }
                },
            };
            new Chart(ctx, config);
        }
    });
</script>

</body>
</html>
