<!DOCTYPE html>
<html>
    <head>
        <title>Edit Question</title>
        <meta charset="UTF-8">
        <base href="<?= $web_root ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
        <link href="css/form.css" rel="stylesheet" type="text/css"/>
    </head> 
    <header>
        <div class="py-3 position-relative" style="border-bottom: 1px solid grey;">
                <form action="form/form" method="post">
                    <button type="submit" style="background: transparent; border: none;">
                        <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                            <span class="text-primary material-symbols-outlined">arrow_back</span>
                        </div>
                    </button>
                </form>
        </div>
    </header>
    <body class="bg-dark">
        <div class="container-form bg-dark text-white">
            <h3 class="text-white p-3">Statistics of form "<?= $form->title ?>":</h3>

            <form action="form/analyze" method="post">
            <input type="hidden" name="id_form" value="<?= htmlspecialchars($form->id, ENT_QUOTES) ?>">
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
        </div> 
    </body>
</html>