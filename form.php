<?php
session_start();

$name = $email = $password = $mobile = $dept = "";
$hobbies = [];
$errors = [];

function clean_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Name validation: letters and spaces only, required
    if (empty($_POST['name'])) {
        $errors['name'] = "Name is required";
    } else {
        $name = clean_input($_POST['name']);
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $errors['name'] = "Only letters and spaces allowed in Name";
        }
    }

    // Email validation: required and valid format
    if (empty($_POST['email'])) {
        $errors['email'] = "Email is required";
    } else {
        $email = clean_input($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format";
        }
    }

    // Password validation: required, min 6 chars
    if (empty($_POST['password'])) {
        $errors['password'] = "Password is required";
    } else {
        $password = $_POST['password'];
        if (strlen($password) < 6) {
            $errors['password'] = "Password must be at least 6 characters";
        }
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
    }

    // Mobile validation: optional but if filled must be exactly 10 digits
    if (!empty($_POST['mobile'])) {
        $mobile = clean_input($_POST['mobile']);
        if (!preg_match("/^[0-9]{10}$/", $mobile)) {
            $errors['mobile'] = "Mobile number must be exactly 10 digits";
        }
    } else {
        $mobile = "";
    }

    // Department dropdown: required and must be valid option
    if (empty($_POST['dept'])) {
        $errors['dept'] = "Department selection is required";
    } else {
        $dept = clean_input($_POST['dept']);
        $valid_depts = ["IT", "HR", "Sales"];
        if (!in_array($dept, $valid_depts)) {
            $errors['dept'] = "Invalid department selected";
        }
    }

    // Hobbies checkbox: at least one selected and valid
    if (empty($_POST['hobby'])) {
        $errors['hobby'] = "Select at least one hobby";
    } else {
        $hobbies = $_POST['hobby'];
        $valid_hobbies = ["Reading", "Sports", "Music"];
        foreach ($hobbies as $hobby) {
            if (!in_array($hobby, $valid_hobbies)) {
                $errors['hobby'] = "Invalid hobby selected";
                break;
            }
        }
    }

    if (empty($errors)) {
        $hobbies_str = implode(", ", $hobbies);
        $line = "Name: $name | Email: $email | Password Hash: $password_hashed | Mobile: $mobile | Department: $dept | Hobbies: $hobbies_str" . PHP_EOL;
        file_put_contents("submissions.txt", $line, FILE_APPEND);

        $_SESSION['success'] = "Form submitted successfully!";
        // Clear values for next submission
        $name = $email = $password = $mobile = $dept = "";
        $hobbies = [];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Form with Validation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="container mt-5">
    <h2 class="mb-4 text-center">User Feedback Form</h2>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" novalidate>
        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Name *</label>
            <input type="text" name="name" id="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($name); ?>" required>
            <?php if (isset($errors['name'])): ?>
                <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
            <?php endif; ?>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" name="email" id="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email); ?>" required>
            <?php if (isset($errors['email'])): ?>
                <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
            <?php endif; ?>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password *</label>
            <input type="password" name="password" id="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" required>
            <?php if (isset($errors['password'])): ?>
                <div class="invalid-feedback"><?php echo $errors['password']; ?></div>
            <?php endif; ?>
        </div>

        <!-- Mobile -->
        <div class="mb-3">
            <label for="mobile" class="form-label">Mobile Number (Optional)</label>
            <input type="text" name="mobile" id="mobile" class="form-control <?php echo isset($errors['mobile']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($mobile); ?>" placeholder="10-digit number">
            <?php if (isset($errors['mobile'])): ?>
                <div class="invalid-feedback"><?php echo $errors['mobile']; ?></div>
            <?php endif; ?>
        </div>

        <!-- Department Dropdown -->
        <div class="mb-3">
            <label for="dept" class="form-label">Department *</label>
            <select name="dept" id="dept" class="form-select <?php echo isset($errors['dept']) ? 'is-invalid' : ''; ?>" required>
                <option value="">Select Department</option>
                <?php
                $departments = ["IT", "HR", "Sales"];
                foreach ($departments as $d) {
                    $selected = ($dept === $d) ? "selected" : "";
                    echo "<option value=\"$d\" $selected>$d</option>";
                }
                ?>
            </select>
            <?php if (isset($errors['dept'])): ?>
                <div class="invalid-feedback"><?php echo $errors['dept']; ?></div>
            <?php endif; ?>
        </div>

        <!-- Hobbies Checkbox -->
        <div class="mb-3">
            <label class="form-label d-block">Hobbies * (Select at least one)</label>
            <?php
            $allHobbies = ["Reading", "Sports", "Music"];
            foreach ($allHobbies as $hobbyOption):
                $checked = in_array($hobbyOption, $hobbies) ? "checked" : "";
            ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input <?php echo isset($errors['hobby']) ? 'is-invalid' : ''; ?>" type="checkbox" name="hobby[]" id="hobby_<?php echo $hobbyOption; ?>" value="<?php echo $hobbyOption; ?>" <?php echo $checked; ?>>
                    <label class="form-check-label" for="hobby_<?php echo $hobbyOption; ?>"><?php echo $hobbyOption; ?></label>
                </div>
            <?php endforeach; ?>
            <?php if (isset($errors['hobby'])): ?>
                <div class="invalid-feedback d-block"><?php echo $errors['hobby']; ?></div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
    </form>

    <p class="mt-3"><small>* Required fields</small></p>
</body>
</html>
