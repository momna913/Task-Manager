<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a Team</title>
    <link rel="stylesheet" href="create_team.css"> <!-- Optional: Add your CSS file -->
</head>
<body>

    <div class="container">
        <h2>Create a Team</h2>
        <form action="save_team.php" method="POST">
            
            <div class="form-group">
                <label for="name">Team Name:</label>
                <input type="text" id="name" name="name" required placeholder="Enter team name">
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" placeholder="Enter a brief description of the team"></textarea>
            </div>

            <div class="form-group">
                <label for="privacy">Privacy:</label>
                <select id="privacy" name="privacy">
                    <option value="Public">Public</option>
                    <option value="Private">Private</option>
                    <option value="Friends Only">Friends Only</option>
                    <option value="Team-Only">Team-Only</option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">Create Team</button>
            </div>

        </form>
    </div>

</body>
</html>
