<?php
if (isset($_GET['project_url'])) {
    $detailUrl = $_GET['project_url'];
} else {
    if (isset($projectUrl)) {
        $detailUrl = $projectUrl;
    } else {
        // Erorr 
    }
}

$project = $db->prepare('SELECT * FROM projects WHERE project_url=?');
$project->execute(array($detailUrl));
$projectGet = $project->fetch(PDO::FETCH_ASSOC);
if ($project->rowCount() > 0) { ?>

    <section>
        <div class="form-container">
            <!-- Content -->
            <div class="content-box">
                <div class="preview-box">
                    <img src="<?php echo $websiteUrl . '/image/' . $projectGet['project_image'] ?>" alt="<?php echo $projectGet['project_title'] ?>">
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
                        <input type="title" name="projectTitle" value="<?php echo $projectGet['project_title'] ?>">
                    </div>
                    <div class="input-box">
                        <span>Category</span>
                        <select name="projectCategory">
                            <?php
                            $category = $db->prepare("SELECT * FROM categories WHERE category_type=? ORDER BY category_id DESC");
                            $category->execute(array('portfolio'));
                            $category_sel = $category->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($category_sel as $row) { ?>
                                <option value="<?php echo $row["category_id"]; ?>" <?php if ($projectGet['project_category'] == $row['category_id']) {
                                                                                        echo 'selected';
                                                                                    } ?>><?php echo $row["category_name"]; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="input-box">
                        <span>Description</span>
                        <textarea name="projectDescription" cols="30" rows="10"><?php echo $projectGet['project_description'] ?></textarea>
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
        $('.portfolio-page-btn').addClass('selected-page');

        // Project Update
        $('#update-btn').on('click', function() {
            $(".overlay").fadeIn(5);
            $(".overlay").css('pointer-events', 'auto');

            var form = $('#post-data')[0]
            var formData = new FormData(form);
            formData.append('projectId', <?php echo $projectGet['project_id'] ?>);
            formData.append('projectEdit', true);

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

<?php } else {
    // Not Found
}
