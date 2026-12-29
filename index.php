
<?php
$pageTitle = "OshyEXAMPLE";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($pageTitle); ?>
    </title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>HTML and CSS Example</h1>

    <div class="container">

        <!-- BOX 1 -->
        <div class="box">
            <h2>Box 1</h2>

            <p class="settext">
                This is the first box.
            </p>

            <a href="https://mtcore.dk">
                Visit MTCore
            </a>
        </div>

        <!-- BOX 2 -->
        <div class="box">
            <h2>Box 2</h2>

            <p class="highlight">
                This is the second box.
            </p>
        </div>

        <!-- BOX 3 -->
        <div class="box">
            <h2>Box 3</h2>

            <p class="load">
                This is the third box.
            </p>
        </div>

    </div>

    <!-- JAVASCRIPT RESTRICTIONS -->
    <script>

        // Disable right-click
        document.addEventListener("contextmenu", function(event) {
            event.preventDefault();
        });

        // Block selected keyboard shortcuts
        document.addEventListener("keydown", function(event) {

            if (event.key === "F12") {
                event.preventDefault();
            }

            if (event.ctrlKey && event.shiftKey &&
                ["I", "J", "C"].includes(event.key.toUpperCase())) {
                event.preventDefault();
            }

            if (event.ctrlKey &&
                event.key.toUpperCase() === "U") {
                event.preventDefault();
            }

        });

    </script>

</body>
</html>
