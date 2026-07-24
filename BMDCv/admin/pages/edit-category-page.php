<?php
if (isset($_GET['category_url'])) {
    $detailUrl = $_GET['category_url'];
} else {
    if (isset($categoryUrl)) {
        $detailUrl = $categoryUrl;
    } else {
        // Erorr 
    }
}

$category = $db->prepare('SELECT * FROM categories WHERE category_url=?');
$category->execute(array($detailUrl));
$categoryGet = $category->fetch(PDO::FETCH_ASSOC);
if ($category->rowCount() > 0) {
?>
    <section>
        <div class="form-container">

            <!-- Content -->
            <div class="content-box">
                <div class="preview-box">
                    <img src="<?php echo $websiteUrl . '/image/' . $categoryGet['category_image']; ?>" alt="<?php echo $categoryGet['category_name'] ?>">
                </div>
            </div>

            <!-- Meta -->
            <div class="meta-box">
                <form id="post-data">
                    <div class="drag-image">
                        <div class="icon"><i class="fas fa-cloud-upload-alt"></i></div>
                        <h6 class='drag-text'>Drag & Drop File Here</h6>
                        <span>OR</span>
                        <button type="button">Browse File</button>
                        <input type="file" name="categoryImage" hidden>
                    </div>
                    <div class="input-box">
                        <span>Category Name</span>
                        <input type="title" name="categoryName" value='<?php echo $categoryGet['category_name'] ?>'>
                    </div>
                    <div class="input-box">
                        <span>Category Type</span>
                        <select name="categoryType">
                            <option value="blog" <?php if ($categoryGet['category_type'] == 'blog') {
                                                        echo 'selected';
                                                    } ?>>Blog</option>
                            <option value="portfolio" <?php if ($categoryGet['category_type'] == 'portfolio') {
                                                            echo 'selected';
                                                        } ?>>Portfolio</option>
                        </select>
                    </div>
                    <div class="input-box">
                        <span>Category Description</span>
                        <textarea name="categoryDescription" cols="30" rows="10"><?php echo $categoryGet['category_description'] ?></textarea>
                    </div>
                    <div class="btn-box">
                        <button class="primary-btn" id="update-btn" type="button">Publish</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        $('.selected-page').removeClass('selected-page');
        $('.category-page-btn').addClass('selected-page');

        // Category Update
        $('#update-btn').on('click', function() {
            $(".overlay").fadeIn(5);
            $(".overlay").css('pointer-events', 'auto');

            var form = $('#post-data')[0];
            var formData = new FormData(form);
            var dataId = <?php echo $categoryGet['category_id'] ?>;
            formData.append('categoryId', dataId);
            formData.append('categoryEdit', true);

            $.ajax({
                url: '<?php echo $adminUrl ?>/process/category-process.php',
                type: 'post',
                data: formData,
                contentType: false,
                processData: false,
                success: function(result) {
                    $(".overlay").fadeOut(1000);
                    $(".overlay").css('pointer-events', 'none');

                    const obj = JSON.parse(result);
                    var status = obj.status;
                    var message = obj.message;

                    SnackBar({
                        message,
                        status
                    })

                    if (status == "success") {
                        $('#category-btn').click()
                    }
                }
            });
        })

        // Drop Image Load
        const dropArea = document.querySelector(".drag-image"),
            imagePreview = document.querySelector(".preview-box"),
            dragText = dropArea.querySelector(".drag-text"),
            button = dropArea.querySelector("button"),
            input = dropArea.querySelector("input");
        let file;

        button.onclick = () => {
            input.click();
        }

        input.addEventListener("change", function() {

            file = this.files[0];
            dropArea.classList.add("active");
            viewfile();
        });

        dropArea.addEventListener("dragover", (event) => {
            event.preventDefault();
            dropArea.classList.add("active");
            dragText.textContent = "Release to Upload File";
        });


        dropArea.addEventListener("dragleave", () => {
            dropArea.classList.remove("active");
            dragText.textContent = "Drag & Drop to Upload File";
        });

        dropArea.addEventListener("drop", (event) => {
            event.preventDefault();

            file = event.dataTransfer.files[0];
            viewfile();
        });

        function viewfile() {
            let fileType = file.type;
            let validExtensions = ["image/jpeg", "image/jpg", "image/png", "image/webp"];
            if (validExtensions.includes(fileType)) {
                let fileReader = new FileReader();
                fileReader.onload = () => {
                    let fileURL = fileReader.result;
                    let imgTag = `<img src="${fileURL}" alt="image">`;
                    imagePreview.innerHTML = imgTag;
                }
                fileReader.readAsDataURL(file);
            } else {
                SnackBar({
                    message: 'This is not an Image File!',
                    status: 'info'
                })
                dropArea.classList.remove("active");
                dragText.textContent = "Drag & Drop to Upload File";
            }
        }
    </script>

<?php } else {
    // Not Found
}
