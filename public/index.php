<?php
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$fields = ['name'=>'Full name', 'usn'=>'University seat number (USN)', 'email'=>'Email address',
           'phone'=>'Mobile number', 'branch'=>'Branch', 'semester'=>'Semester', 'workshop'=>'Workshop'];
$options = [
    'branch'=>['Computer Science and Engineering','Information Science and Engineering','Electronics and Communication','Electrical and Electronics','Mechanical Engineering','Civil Engineering','Other'],
    'semester'=>range(1,8),
    'workshop'=>['Web development with PHP','Python for data analysis','Git and GitHub essentials']
];
$values = $errors = [];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
foreach ($fields as $key=>$label) {
    $input = $_POST[$key] ?? '';
    $values[$key] = is_string($input) ? trim($input) : '';
}
$values['usn'] = strtoupper($values['usn']);
if ($submitted) {
    if (!preg_match("/^[\\p{L}][\\p{L}\\p{M} .’'-]{1,79}$/u", $values['name']))
        $errors['name'] = 'Enter a name between 2 and 80 characters.';
    if (!preg_match('/^[A-Z0-9]{6,15}$/D', $values['usn']))
        $errors['usn'] = 'Use 6 to 15 letters or digits.';
    if (strlen($values['email']) > 254 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL))
        $errors['email'] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9]{10}$/D', $values['phone']))
        $errors['phone'] = 'Enter a 10-digit mobile number.';
    foreach ($options as $key=>$choices) {
        if (!in_array($values[$key], array_map('strval', $choices), true))
            $errors[$key] = 'Select a valid option.';
    }
}
$success = $submitted && !$errors;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Workshop registration | Campus Lab</title>
<link rel="stylesheet" href="style.css">
<script defer src="jquery.min.js"></script>
<script defer src="script.js"></script>
</head>
<body>
<header><b><span class="mark">CL</span> Campus Lab</b><span>Student workshops</span></header>
<main>
<aside>
<small>ENGINEERING SERIES</small>
<h1>Workshop <br>registration</h1>
<p>Choose a hands-on session and bring a printed copy of your registration.</p>
<svg viewBox="0 0 320 230" aria-hidden="true">
<circle cx="222" cy="99" r="70" fill="#ffb456"/>
<g stroke="#abc5ff" stroke-width="1.5" fill="#19367a">
<path d="M-10 142L70 96 150 142V240H-10Z M130 240V125L230 68 330 125V240Z"/>
<path d="M165 240V144L230 107 295 144V240 M180 240V153L230 125 280 153V240 M195 240V162L230 143 265 162V240 M210 240V171L230 161 250 171V240"/>
<path d="M0 160H130M0 177H130M0 194H130M0 211H130M25 160V230M60 160V230M95 160V230M230 68V25L265 35 230 45"/>
</g></svg>
</aside>
<section>
<?php if ($success): ?>
<small>REGISTRATION COPY</small>
<h2>Registration successful</h2>
<p>Your details are below. Print or save this page before leaving.</p>
<dl>
<?php foreach ($fields as $key=>$label): ?>
<div><dt><?= $label ?></dt><dd><?= escape($values[$key]) ?></dd></div>
<?php endforeach ?>
</dl>
<div class="actions"><a href="./">New registration</a><button id="print" type="button">Print / Save PDF</button></div>
<?php else: ?>
<h2>Student details</h2>
<p>All fields are required.</p>
<?php if ($errors): ?><p role="alert">Correct the highlighted fields and submit again.</p><?php endif ?>
<form method="post" action="./">
<?php foreach ($fields as $key=>$label): ?>
<label><?= $label ?>
<?php if (isset($options[$key])): ?>
<select name="<?= $key ?>" required>
<option value="">Select <?= $key ?></option>
<?php foreach ($options[$key] as $choice): ?>
<option <?= $values[$key] === (string)$choice ? 'selected' : '' ?>><?= escape($choice) ?></option>
<?php endforeach ?>
</select>
<?php else: ?>
<input name="<?= $key ?>" value="<?= escape($values[$key]) ?>" required
<?php if ($key==='phone'): ?>type="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="10 digits"
<?php elseif ($key==='email'): ?>type="email" maxlength="254" placeholder="student@example.com"
<?php elseif ($key==='usn'): ?>pattern="[a-zA-Z0-9]{6,15}" maxlength="15" placeholder="e.g. 1BI24CS001"
<?php else: ?>minlength="2" maxlength="80" placeholder="As on your college ID"
<?php endif ?>>
<?php endif ?>
<?php if (isset($errors[$key])): ?><em><?= $errors[$key] ?></em><?php endif ?>
</label>
<?php endforeach ?>
<div class="actions"><a href="./">Clear form</a><button type="submit">Register <span aria-hidden="true">→</span></button></div>
</form>
<?php endif ?>
</section>
</main>
<footer>Programming Assignment 2 · Jeevan BC · Demo only. The app does not store registrations.</footer>
</body></html>
