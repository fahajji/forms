<!DOCTYPE html>
<html>
<head>
    <title><?=$action_question?></title>
    <meta charset="UTF-8">
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="css/form.css" rel="stylesheet" type="text/css"/>
    <script>
        const minTitle = <?= intval(Configuration::get("title_min_length")) ?>;
        const maxTitle = <?= intval(Configuration::get("title_max_length")) ?>;
        const minDesc = <?= intval(Configuration::get("description_min_length")) ?>;
    </script>
    <script src="scripts/validate_question.js" type="text/javascript"></script>
</head>
<header>
    <div class="py-4 position-relative" style="border-bottom: 1px solid grey;">
        <a href="form/manage/<?=$form->id?>/<?=$save_search?>">
            <div class="position-absolute top-50 start-0 translate-middle ms-4" style="font-size: 2.5rem; margin-top: -5px;">
                <span class="text-primary material-symbols-outlined">arrow_back</span>
            </div>
        </a>
        <form action="question/<?=$action_question?>" method="post">
            <input type="hidden" name="id_form" value="<?= $form->id ?>">
            <input type="hidden" name="question" value="<?= $id_question ?>">

            <div class="position-absolute top-50 end-0 translate-middle me-2">
                <button id="save-button" type="submit" class="btn p-0" style="background: transparent; border: none; font-size: 1.5rem;">
                    <span class="text-primary material-symbols-outlined">save</span>
                </button>
            </div>
    </div>
</header>
<body class="bg-dark">

<div class="container-lg mt-4 bg-dark text-white">

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input id="title" name="title" class="bg-dark form-control text-white
                        <?php if (!empty($errors_title)): ?>is-invalid
                        <?php elseif(!empty($title) && empty($errors_title)): ?>is-valid
                        <?php endif; ?>"
               value="<?= $title ?>">

        <div class="errors_title" >
            <?php if (!empty($errors_title)): ?>
                <ul class="text-danger">
                    <?php foreach($errors_title as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach ?>
                </ul>
            <?php endif; ?>
        </div>


    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" class="bg-dark form-control text-white
                        <?php if (!empty($error_description)): ?>is-invalid
                        <?php elseif(!empty($title) && empty($error_description)): ?>is-valid
                        <?php endif; ?>"
                        rows="7"><?= $description != null ? $description : ''  ?></textarea>

        <div class="error_description">
            <?php if(!empty($error_description)): ?>
                <ul class="text-danger">
                    <li><?= $error_description ?></li>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <div class="mb-3">

        <label class="bg-dark form-label">Type:</label><br />
        <select class="bg-dark text-white form-control
                        <?php if (!empty($error_type)): ?>is-invalid
                        <?php elseif(!empty($type) && empty($error_type)): ?>is-valid
                        <?php endif; ?>"
                        name="type" style="width: 100%;">

            <option value="">-- Select a type -- </option>
            <option value="short" <?= $type === 'short' ? 'selected' : '' ?>>Short text</option>
            <option value="long" <?= $type === 'long' ? 'selected' : '' ?>>Long text</option>
            <option value="date" <?= $type === 'date' ? 'selected' : '' ?>>Date</option>
            <option value="email" <?= $type === 'email' ? 'selected' : '' ?>>Email</option>

        </select>

        <div class="error_type">
            <?php if (!empty($error_type)): ?>
                <ul class="text-danger">
                    <li><?= $error_type ?></li>
                </ul>
            <?php endif; ?>
        </div>

    </div>

    <div class="mb-3">

        <input name="required" type="checkbox" value="1" <?= $required ? 'checked' : '' ?>>
        <label class="bg-dark form-label">Required question</label>

    </div>
    </form>
</div>
</body>
</html>