<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Assets/Style/style.css"/>
</head>
<body>
    <?php
        session_start();
        require_once 'procces.php';
    ?>

    <div class="form-container">
        <h2>Book Information</h2>

            <form action="#" method="post">
                <label for="ftitle">Book Title</label>
                <input type="text" id="ftitle" name="ftitle" required>
                <label for="title">Book Author</label>
                <input type="text" id="fauthor" name="fauthor" required>
                <label for="fcopies">Number of Copies</label>
                <input type="number" id="fcopies" name="fcopies" min="1" required>

                <button type="submit">Save Book</button>
            </form>
    </div>

    <?php
        if(isset($_POST['ftitle'])) {
            $proccess = new Procces($_POST['ftitle'],$_POST['fauthor'],$_POST['fcopies']);

            $_SESSION['proccesses'][] = [   'ftitle' => $proccess->getTitle(),
                                            'fauthor' => $proccess->getAuthor(),
                                            'fcopies' => $proccess->getCopies()];
        }
    ?>

    <main>
        <div>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Copies</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(empty($_SESSION['proccesses'])) { ?>
                        <tr>
                            <td>No data available</td>
                        </tr>
                    <?php } else {
                        foreach($_SESSION['proccesses'] as $data) { ?>
                            <tr>
                                <td><?php echo $data['ftitle'] ?></td>
                                <td><?php echo $data['fauthor'] ?></td>
                                <td><?php echo $data['fcopies'] ?></td>
                            </tr>
                       <?php }
                     } ?>
                </tbody>
            </table>
        </div>
    </main>
    
</body>
</html>