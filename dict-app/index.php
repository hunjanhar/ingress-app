<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <title>WordWise</title>
</head>

<body>

  <nav class="navbar navbar-light bg-light">
    <div class="navbar-brand">
      <img src="images/logo.png" width="30" height="30" class="d-inline-block align-top" alt="">
      WordWise
    </div>
  </nav>

  <div class="container pl-5 pr-5 mt-3 mb-3">
    <div class="jumbotron jumbotron-fluid">
      <div class="container">
        <h1 class="display-4">Enter Word</h1>
        
        <form method="post" id="dictionaryForm">
          <div class="form-group">
            <label for="text">Word</label>
            <input type="text" class="form-control" id="text" placeholder="Enter word" name="word" required>
          </div>
          
          <button type="submit" class="btn btn-primary" id="submitBtn">
            <span class="spinner-border spinner-border-sm d-none mr-2" id="btnSpinner" role="status" aria-hidden="true"></span>
            <span id="btnText">Submit</span>
          </button>
        </form>

      </div>
    </div>
  </div>

  <?php
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $word = $_POST['word'];
    $url = "https://api.dictionaryapi.dev/api/v2/entries/en/$word";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // Added User-Agent header (required by some public APIs)
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0'); 
    $res = curl_exec($ch);

    if (curl_errno($ch)) {
      die("Error Occurred: " . curl_error($ch));
    }
    curl_close($ch);

    $data = json_decode($res, true);

    if (is_array($data) && !empty($data[0]) && isset($data[0]['word'])) {
      echo '<div class="container pl-5 pr-5 mt-3 mb-3">
              <div class="jumbotron">
                <h1 class="display-4"><b>' . htmlspecialchars(ucfirst(strtolower($data[0]['word'])))  . '</b> (' . htmlspecialchars($data[0]['meanings'][0]['partOfSpeech']) . ')</h1>
                <p class="lead"><b>Definition: </b>"' . htmlspecialchars($data[0]['meanings'][0]['definitions'][0]['definition'])  . '"</p>
                <hr class="my-4">
                <p class="lead">
                  <a class="btn btn-primary btn-lg" href="' . htmlspecialchars($data[0]['sourceUrls'][0] ?? '#') . '" target="_blank" role="button">More details</a>
                </p>
              </div>
            </div>';
    } else {
      echo '<div class="container pl-5 pr-5"><div class="alert alert-warning text-center" role="alert">
              <h3>No information available for "<b>' . htmlspecialchars($word) . '</b>"</h3>
            </div></div>';
    }
  }
  ?>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

  <script>
    document.getElementById('dictionaryForm').addEventListener('submit', function () {
      const submitBtn = document.getElementById('submitBtn');
      const spinner = document.getElementById('btnSpinner');
      const btnText = document.getElementById('btnText');

      spinner.classList.remove('d-none');
      btnText.textContent = 'Searching...';
      submitBtn.disabled = true;
    });
  </script>
</body>

</html>