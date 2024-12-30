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
        <div class="py-4 position-relative">
                <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                    <span class="text-primary material-symbols-outlined">arrow_back</span>
                </div>
        </div>
    </header>
    <body class="bg-dark">
       
        
            <h2 class="text-white">Statistics of form "<?= $form->title ?>":</h1>

            <div class="input-group mb-3">
                <select class="bg-dark text-white form-control w-auto p-3>

                    <option value="">-Question-</option>
                        <?php foreach ($questions as $question): ?>
                    
                            <option value="questions"><?= $question->title ?></option>
                        
                        <?php endforeach; ?>
                </select>

                <button class="btn btn-outline-secondary" type="button">
                    <span class="bg-primary text-white material-symbols-outlined"> visibility </span>
                </button>
            </div>


            <table class="table table-dark">
                <thead>
                    <tr>
                        <th scope="col">Value</th>
                        <th scope="col">Count</th>
                        <th scope="col">Ratio</th>
                        
                    </tr>
                </thead>
    </body>
</html>