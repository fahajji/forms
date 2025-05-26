<!DOCTYPE html>
<html>
    <head>
        <title>Analyze</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
    </head> 
    <header>
        <div class="py-3 position-relative" style="border-bottom: 1px solid grey;">
                <a href="form/manage/<?=$form->id?>/<?=$save_search?>">
                    <button type="submit" style="background: transparent; border: none;">
                        <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                            <span class="text-primary material-symbols-outlined">arrow_back</span>
                        </div>
                    </button>
                </a>
        </div>
    </header>
    <body class="bg-dark">
        <div class="container-form bg-dark text-white">
            <h3 class="text-white p-3">Statistics of form "<?= $form->title ?>":</h3>

            <form action="form/analyze_question" method="post">
                <input type="hidden" name="id_form" value="<?=$form->id?>">
                <input type="hidden" name="save_search" value="<?=$save_search?>">
                <div class="input-group mb-3 p-3">
                    <select name="question_stat" class="bg-dark text-white form-control" style="border: 1px solid grey;" required>
                        <option value="">-Question-</option>

                        <?php if(isset($_POST['question_stat'])): ?>
                            <?php foreach ($questions as $question): ?>
                                <option value="<?= htmlspecialchars($question->id, ENT_QUOTES) ?>" <?= $question->id == $question_stat->id  ? 'selected' : '' ?>>
                                    <?= $question->title ?></option>
                            <?php endforeach; ?>

                        <?php else: ?>
                        
                            <?php foreach ($questions as $question): ?>
                                <option value="<?= htmlspecialchars($question->id, ENT_QUOTES) ?>"><?= $question->title ?></option>
                            <?php endforeach; ?>
                       <?php endif; ?>
                    </select>   

                    <button type="submit" class="bg-primary btn btn-outline-secondary " type="button">
                        <span class="text-white align-middle material-symbols-outlined"> visibility </span>
                    </button>
                </div>
            </form>

            <?php if(isset($_POST['question_stat'])): {
                $question_stat = $_POST['question_stat'];
                $values = array_column($answers, 'value');
                $occurences = array_count_values($values);
                $totalResponses = count($values); ?>

                <table class="table table-dark mx-auto" style="width:97%">
                    <thead>
                        <tr>
                            <th scope="col">Value</th>
                            <th scope="col">Count</th>
                            <th scope="col">Ratio</th>
                        </tr>
                    </thead>
                    <?php foreach ($occurences as $values => $count):
                        $ratio = (int)(($count / $totalResponses) * 100) ?>
                    <tbody>
                    <tr>
                        <th scope="row"><?= $values ?></th>
                        <td><?= $count ?></td>
                        <td><?= $ratio ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                    <?php } ?>    
                </tbody>
                </table>   
            <?php endif ?>

            <?php if(isset($_POST['question_stat'])): ?>
                <div class="mt-2 mx-auto w-100 w-md-75 w-xl-50" style="max-width: 600px;">

                <canvas id="resultsChart" width="600" height="600"></canvas>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const ctx = document.getElementById('resultsChart').getContext('2d');

                        const data = {
                            labels: <?= json_encode(array_keys($occurences)) ?>,
                            datasets: [{
                                label: 'Répartition (%)',
                                data: <?= json_encode(array_map(function($count) use ($totalResponses) {
                                    return round(($count / $totalResponses) * 100, 2);
                                }, array_values($occurences))) ?>,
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
                                    }
                                }
                            },
                        };

                        new Chart(ctx, config);
                    });
                </script>
            <?php endif; ?>
        </div> 
    </body>
</html>