<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo</title>
    <link rel="stylesheet" href="style.css">
<link rel="shortcut icon" href="favicon/favicon.ico" type="image/x-icon">
</head>
<body>


<?php

// "Do Androids Dream of Electric Sheep" was released in 1968.
// "Project Hail Mary" was released in 2021.

$books = [
	[
		'name' => 'Do Androids Dream of Electric Sheep',
		'author' => 'Philip K. Dick',
		'purchaseUrl' => 'http://example.com',
        'releaseYear' => 'Do Androids Dream of Electric Sheep" was released in 1968.'
	],
	[
		'name' => 'Project Hail Mary',
		'author' => 'Andy Weir',
		'purchaseUrl' => 'http://example.com',
        'releaseYear' => 'Project Hail Mary" was released in 2021.'
	]
];
?>

<ul>
    <?php foreach ($books as $book): ?>
        <li>
            <a href= "<?= $book['purchaseUrl']?>">
                <?= $book['name'];?>
            </a>
        </li>
        <li>
                <?= $book['author'];?>
        </li>
        <li>
                <?= $book['releaseYear'];?>
        </li>
    <?php endforeach;?> 
</ul>



</body>
</html>