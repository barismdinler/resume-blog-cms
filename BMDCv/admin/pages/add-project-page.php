    <section>
        <!-- Category Alert -->
        <?php
        $category = $db->prepare('SELECT * FROM categories WHERE category_type=? ORDER BY category_id DESC LIMIT 6');
        $category->execute(array('portfolio'));
        $categoryGet = $category->fetchAll(PDO::FETCH_ASSOC);
        if (!$category->rowCount() > 0) { ?>
            <div class="notification">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30.849" height="30.849" viewBox="0 0 30.849 30.849">
                        <path id="Icon_metro-warning" data-name="Icon metro-warning" d="M17.995,4.723,30.922,30.487H5.068L17.995,4.723Zm0-2.795a2.23,2.23,0,0,0-1.834,1.345L2.994,29.516c-1.009,1.793-.151,3.261,1.907,3.261H31.089c2.058,0,2.916-1.467,1.907-3.261h0L19.829,3.273a2.23,2.23,0,0,0-1.834-1.345Zm1.928,25.064a1.928,1.928,0,1,1-1.928-1.928A1.928,1.928,0,0,1,19.923,26.992Zm-1.928-3.856a1.928,1.928,0,0,1-1.928-1.928V15.424a1.928,1.928,0,1,1,3.856,0v5.784A1.928,1.928,0,0,1,17.995,23.136Z" transform="translate(-2.571 -1.928)" fill="#9a0000" />
                    </svg>
                </div>
                <span>No category has been added for the Portfolio, please add a category first.</span>
            </div>
        <?php } ?>

        <div class="form-container">
            <!-- Content -->
            <div class="content-box">
                <div class="preview-box">
                    <div class="image-placeholder">Please choose a picture</div>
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
                        <input type="file" name="projectImage" hidden>
                    </div>
                    <div class="input-box">
                        <span>Title</span>
                        <input type="title" name="projectTitle">
                    </div>
                    <div class="input-box">
                        <span>Category</span>
                        <select name="projectCategory">
                            <?php
                            $category = $db->prepare("SELECT * FROM categories WHERE category_type=? ORDER BY category_id DESC");
                            $category->execute(array('portfolio'));
                            $category_sel = $category->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($category_sel as $row) { ?>
                                <option value="<?php echo $row["category_id"]; ?>"><?php echo $row["category_name"]; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="input-box">
                        <span>Description</span>
                        <textarea name="projectDescription" cols="30" rows="10"></textarea>
                    </div>
                    <div class="btn-box">
                        <button class="primary-btn" id="add-btn" type="button">Publish</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        $('.selected-page').removeClass('selected-page');
        $('.portfolio-page-btn').addClass('selected-page');

        // Project Update
        $('#add-btn').on('click', function() {
            $(".overlay").fadeIn(5);
            $(".overlay").css('pointer-events', 'auto');

            var form = $('#post-data')[0]
            var formData = new FormData(form);
            formData.append('projectAdd', true);

            $.ajax({
                url: '<?php echo $adminUrl ?>/process/project-process.php',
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
                        $('#portfolio-btn').click()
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