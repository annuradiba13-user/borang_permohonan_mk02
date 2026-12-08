<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Permohonan Pinjaman Peralatan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-body p-4">

            <div class="d-flex justify-content-end gap-2 mb-3">
              <a href="index.php?sumber=session" class="btn btn-outline-primary btn-sm">Session</a>
              <a href="index.php?sumber=cookies" class="btn btn-outline-success btn-sm">Cookies</a>
              <a href="index.php?sumber=mysql" class="btn btn-outline-dark btn-sm">MySQL</a>
            </div>

            <h1 class="h4 mb-4">Permohonan Pinjaman Peralatan</h1>

            <?php if ($dbError !== ''): ?>
              <div class="alert alert-danger" role="alert"><?= e($dbError) ?></div>
            <?php elseif ($savedOk): ?>
              <div class="alert alert-success" role="alert">Data berjaya disimpan ke Session, Cookies &amp; MySQL.</div>
            <?php endif; ?>

            <form action="proses.php" method="POST" novalidate>
              <?php foreach ($labels as $name => $label): ?>
                <div class="mb-3">
                  <label class="form-label">
                    <?= e($label) ?> <span class="text-danger">*</span>
                  </label>
                  <input
                    type="text"
                    name="<?= e($name) ?>"
                    value="<?= e($form[$name]) ?>"
                    class="form-control <?= isset($errors[$name]) ? 'is-invalid' : '' ?>"
                  >
                  <?php if (isset($errors[$name])): ?>
                    <div class="invalid-feedback d-block"><?= e($errors[$name]) ?></div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>

              <button type="submit" class="btn btn-primary w-100">Submit</button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>