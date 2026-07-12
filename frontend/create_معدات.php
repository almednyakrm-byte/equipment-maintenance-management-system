**create_معدات.php**

<?php
// Session validation
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
require_once 'nav.php';

// Include form script
require_once 'form_script.php';

?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-slate-900 font-bold text-lg mb-4">إضافة معدات جديدة</h2>
        <form id="create-equipment-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="text-slate-900 font-bold">اسم المعدات</label>
                    <input type="text" id="name" name="name" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label for="type" class="text-slate-900 font-bold">نوع المعدات</label>
                    <select id="type" name="type" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <option value="">اختر نوع المعدات</option>
                        <option value="معدات ثقيلة">معدات ثقيلة</option>
                        <option value="معدات خفيفة">معدات خفيفة</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="description" class="text-slate-900 font-bold">وصف المعدات</label>
                <textarea id="description" name="description" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">إضافة</button>
        </form>
    </div>
</div>

<?php
// Include footer
require_once 'footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-equipment-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/معدات.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_معدات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>


**form_script.php**

<?php
// Include form script
?>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation-unobtrusive@3.2.12/dist/jquery.validate.unobtrusive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tinymce@5.10.0/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: 'textarea',
        menubar: false,
        plugins: [
            'advlist autolink lists link image charmap print preview anchor',
            'searchreplace visualblocks code fullscreen',
            'insertdatetime media table paste code help wordcount'
        ],
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    });
</script>


**header.php**

<?php
// Include header
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة معدات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
</head>
<body>
    <header class="bg-slate-900 text-white py-4">
        <div class="container mx-auto p-4">
            <div class="flex justify-between items-center">
                <a href="#" class="text-white font-bold text-lg">إدارة معدات</a>
                <ul class="flex items-center">
                    <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الرئيسية</a></li>
                    <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الثانية</a></li>
                    <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الثالثة</a></li>
                </ul>
            </div>
        </div>
    </header>


**nav.php**

<?php
// Include navigation
?>

<nav class="bg-slate-900 text-white py-4">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center">
            <ul class="flex items-center">
                <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الرئيسية</a></li>
                <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الثانية</a></li>
                <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الثالثة</a></li>
            </ul>
            <ul class="flex items-center">
                <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الرئيسية</a></li>
                <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الثانية</a></li>
                <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الثالثة</a></li>
            </ul>
        </div>
    </div>
</nav>


**footer.php**

<?php
// Include footer
?>

<footer class="bg-slate-900 text-white py-4">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center">
            <p class="text-white">2022 &copy; جميع الحقوق محفوظة</p>
            <ul class="flex items-center">
                <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الرئيسية</a></li>
                <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الثانية</a></li>
                <li><a href="#" class="text-white hover:text-indigo-500">الصفحة الثالثة</a></li>
            </ul>
        </div>
    </div>
</footer>