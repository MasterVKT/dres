<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2>Quiz – <?= esc($module['title']) ?></h2>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= base_url('training/quiz/' . $module['id']) ?>">
        <?= csrf_field() ?>
        <?php foreach ($quiz as $i => $q): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <p class="fw-bold"><?= esc($i + 1) ?>. <?= esc($q['question'] ?? 'Question') ?></p>
                    <?php
                    $options = $q['options'] ?? [];
                    $correctIndex = $q['correct_index'] ?? $q['correct'] ?? 0;
                    if (!empty($options)):
                        foreach ($options as $j => $opt):
                            $val = is_array($opt) ? ($opt['label'] ?? $j) : $opt;
                    ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="q<?= $i ?>" id="q<?= $i ?>_<?= $j ?>" value="<?= esc($j) ?>">
                            <label class="form-check-label" for="q<?= $i ?>_<?= $j ?>"><?= esc($val) ?></label>
                        </div>
                    <?php endforeach; else: ?>
                        <input type="text" name="q<?= $i ?>" class="form-control" placeholder="Réponse">
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-success">Envoyer les réponses</button>
    </form>
</div>
<?= $this->endSection() ?>
