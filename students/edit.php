<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Static Navigation - SB uAdmin</title>
    <link href="../css/style.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

</head>

<body>
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.html"> Edit Student Profile</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
        <!-- Navbar Search-->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..."
                    aria-describedby="btnNavbarSearch" />
                <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i
                        class="fas fa-search"></i></button>
            </div>
        </form>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item" href="../index.php">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark bg-dark shadow-lg" id="sidenavAccordion"
                style="background-color: #1a1d20 !important;">
                <div class="sb-sidenav-menu">
                    <div class="nav px-3">


                        <a class="nav-link py-3 rounded-3 mb-1 transition-all active-link" href="../index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            <span class="fw-medium">Dashboard</span>
                        </a>



                        <a class="nav-link collapsed py-3 rounded-3 mb-1 transition-all" href="#"
                            data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false"
                            aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                            <span class="fw-medium">Tables</span>
                            <div class="sb-sidenav-collapse-arrow ms-auto"><i class="fas fa-chevron-down small"></i>
                            </div>
                        </a>

                        <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne"
                            data-bs-parent="#sidenavAccordion">
                            <nav
                                class="sb-sidenav-menu-nested nav ms-4 border-start border-secondary border-opacity-25 ps-3">
                                <a class="nav-link py-2 mb-1 rounded-2 text-muted-hover" href="./students/student.php">
                                    <i class="fas fa-user-graduate me-2 small"></i> Students
                                </a>
                                <a class="nav-link py-2 mb-1 rounded-2 text-muted-hover" href="../teacher/teacher.php">
                                    <i class="fas fa-chalkboard-teacher me-2 small"></i> Teacher
                                </a>
                                <a class="nav-link py-2 mb-1 rounded-2 text-muted-hover" href="../course/course.php">
                                    <i class="fas fa-book me-2 small"></i> Course
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>

            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>
                            <h1 class="text-primary fw-bold mb-0 border-start border-primary border-5 ps-3">
                                <i class="fas fa-user-edit me-2"></i>
                                Edit Student Profile
                            </h1>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0 ps-3">
                                    <li class="breadcrumb-item"><a href="./teacher.php"
                                            class="text-decoration-none text-muted">Student</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Update Profile</li>
                                </ol>
                            </nav>
                        </div>

                        <div class="d-flex align-items-center">
                            <a href="./student.php" class="btn btn-outline-danger shadow-sm px-4">
                                <i class="bi bi-arrow-left me-1"></i> Back to Directory
                            </a>
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="card-body mt-3">
                        <div class="container mt-2">
                            <div class="container mt-5">
                                <div class="card shadow-lg border-0">
                                    <div class="card-header bg-primary text-white p-3">
                                        <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i> Edit Student Record</h5>
                                    </div>

                                    <div class="card-body p-4">
                                        <?php
                                        include "../init/db.init.php";

                                        // Get student ID
                                        $id = $_GET['id'] ?? '';

                                        $student = [];
                                        $courses = [];

                                        // Fetch student data
                                        if ($id) {
                                            $stmt = $db->prepare("SELECT * FROM tbl_students WHERE id = ?");
                                            $stmt->bind_param("i", $id);
                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            $student = $result->fetch_assoc();
                                            $stmt->close();
                                        }

                                        // Fetch courses
                                        $sql = "SELECT id, course_name FROM tbl_course";
                                        $result = $db->query($sql);
                                        if ($result && $result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $courses[] = $row;
                                            }
                                        }
                                        ?>
                                        <form method="POST" action="./editAction.php" enctype="multipart/form-data">
                                            <input type="hidden" name="id"
                                                value="<?= htmlspecialchars($student['id'] ?? '') ?>">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="student_name" class="form-label fw-semibold">Student
                                                        Name</label>
                                                    <input type="text" name="student_name" class="form-control"
                                                        id="student_name"
                                                        value="<?= htmlspecialchars($student['student_name'] ?? '') ?>">
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Gender</label>
                                                    <select name="gender" class="form-select">
                                                        <option disabled>Select gender</option>
                                                        <option value="Male" <?= ($student['gender'] ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
                                                        <option value="Female" <?= ($student['gender'] ?? '') == 'Female' ? 'selected' : '' ?>>Female</option>
                                                        <option value="Other" <?= ($student['gender'] ?? '') == 'Other' ? 'selected' : '' ?>>Other</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Phone</label>
                                                    <input type="text" name="phone" class="form-control"
                                                        value="<?= htmlspecialchars($student['phone'] ?? '') ?>">
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Course Name</label>
                                                    <select name="course" class="form-select">
                                                        <option disabled>Select course</option>
                                                        <?php foreach ($courses as $course): ?>
                                                            <option value="<?= $course['id'] ?>" <?= ($student['course'] ?? '') == $course['id'] ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($course['course_name']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Start Date</label>
                                                    <input type="datetime-local" name="start_date" class="form-control"
                                                        value="<?= htmlspecialchars($student['start_date'] ?? '') ?>">
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">End Date</label>
                                                    <input type="datetime-local" name="end_date" class="form-control"
                                                        value="<?= htmlspecialchars($student['end_date'] ?? '') ?>">
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Total</label>
                                                    <input type="number" id="total" name="total" class="form-control"
                                                        value="<?= htmlspecialchars($student['total'] ?? '') ?>">
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Discount</label>
                                                    <input type="number" id="discount" name="discount"
                                                        class="form-control"
                                                        value="<?= htmlspecialchars($student['discount'] ?? '') ?>">
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Paid</label>
                                                    <input type="number" id="paid" name="paid" class="form-control"
                                                        value="<?= htmlspecialchars($student['paid'] ?? '') ?>">
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Indebted</label>
                                                    <input type="number" id="indebted" name="indebted"
                                                        class="form-control"
                                                        value="<?= htmlspecialchars($student['indebted'] ?? '') ?>">
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Address</label>
                                                    <textarea name="address" class="form-control"
                                                        rows="3"><?= htmlspecialchars($student['address'] ?? '') ?></textarea>
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Remark</label>
                                                    <textarea name="remark" class="form-control"
                                                        rows="3"><?= htmlspecialchars($student['remark'] ?? '') ?></textarea>
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Photo Card Student</label><br>
                                                    <?php if (!empty($student['photo_card_student'])): ?>
                                                        <img id="previewCard" src="<?= $student['photo_card_student'] ?>"
                                                            width="200" class="mb-2">
                                                    <?php else: ?>
                                                        <img id="previewCard" width="200" class="mb-2"
                                                            style="display:none;">
                                                    <?php endif; ?>
                                                    <input type="file" accept="image/*" name="photo_card_student"
                                                        id="photoCardInput" class="form-control">
                                                </div>

                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label">Photo</label><br>
                                                    <?php if (!empty($student['photo'])): ?>
                                                        <img id="previewPhoto" src="<?= $student['photo'] ?>" width="200"
                                                            class="mb-2">
                                                    <?php else: ?>
                                                        <img id="previewPhoto" width="200" class="mb-2"
                                                            style="display:none;">
                                                    <?php endif; ?>
                                                    <input type="file" accept="image/*" name="photo" id="photoInput"
                                                        class="form-control">
                                                </div>

                                                <hr class="my-4">

                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="./student.php"
                                                        class="btn btn-outline-secondary px-4">Cancel</a>
                                                    <button name="btn_update" type="submit"
                                                        class="btn btn-primary px-4 shadow-sm">
                                                        <i class="fas fa-save me-1"></i> Update Student
                                                    </button>
                                                </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
        </div>
        </main>

    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
    <script src="../js/scripts.js"></script>

    <!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>-->
    <!--<script src="js/scripts.js"></script>-->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="../js/datatables-simple-demo.js"></script>
    <script>
        // Preview Photo Card Student
        document.getElementById("photoCardInput").addEventListener("change", function (event) {
            let img = document.getElementById("previewCard");
            img.style.display = "block";
            img.src = URL.createObjectURL(event.target.files[0]);
        });

        // Preview Photo
        document.getElementById("photoInput").addEventListener("change", function (event) {
            let img = document.getElementById("previewPhoto");
            img.style.display = "block";
            img.src = URL.createObjectURL(event.target.files[0]);
        });
    </script>

    <!--calculateIndebted-->
    <script>
        function calculateIndebted() {
            const total = parseFloat(document.getElementById('Total').value) || 0;
            const discount = parseFloat(document.getElementById('discount').value) || 0; // as %
            const paid = parseFloat(document.getElementById('Paid').value) || 0;

            const discountedTotal = total - (total * (discount / 100));
            const indebted = discountedTotal - paid;

            document.getElementById('Indebted').value = indebted.toFixed(2);
        }

        // Attach event listeners
        document.getElementById('Total').addEventListener('input', calculateIndebted);
        document.getElementById('discount').addEventListener('input', calculateIndebted);
        document.getElementById('Paid').addEventListener('input', calculateIndebted);
    </script>
</body>

</html>