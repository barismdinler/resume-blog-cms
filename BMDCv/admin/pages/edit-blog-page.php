<?php
if (isset($_GET['post_url'])) {
    $postUrlSql = $_GET['post_url'];
} else {
    if (isset($postUrl)) {
        $postUrlSql = $postUrl;
    } else {
        // Erorr
    }
}

$blog = $db->prepare('SELECT * FROM blogs WHERE blog_url=?');
$blog->execute(array($postUrlSql));
$blogGet = $blog->fetch(PDO::FETCH_ASSOC);
if ($blog->rowCount() > 0) { ?>

    <section>
        <div class="form-container column-reverse">
            <!-- Content -->
            <div class="content-box">
                <div id="toolbar-container"></div>
                <div id="editor">
                    <?php echo $blogGet['blog_content'] ?>
                </div>

                <script>
                    class MyUploadAdapter {
                        constructor(loader) {
                            this.loader = loader;
                        }
                        upload() {
                            return this.loader.file
                                .then(file => new Promise((resolve, reject) => {
                                    this._initRequest();
                                    this._initListeners(resolve, reject, file);
                                    this._sendRequest(file);
                                }));
                        }
                        abort() {
                            if (this.xhr) {
                                this.xhr.abort();
                            }
                        }
                        _initRequest() {
                            const xhr = this.xhr = new XMLHttpRequest();
                            xhr.open('POST', '<?php echo $websiteUrl ?>/admin/process/image-process.php', true);
                            xhr.responseType = 'json';
                        }
                        _initListeners(resolve, reject, file) {

                            const xhr = this.xhr;
                            const loader = this.loader;
                            const genericErrorText = `Couldn't upload file: ${ file.name }.`;

                            xhr.addEventListener('error', () => reject(genericErrorText));
                            xhr.addEventListener('abort', () => reject());
                            xhr.addEventListener('load', () => {
                                const response = xhr.response;
                                if (!response || response.error) {
                                    return reject(response && response.error ? response.error.message : genericErrorText);
                                }
                                resolve({
                                    default: response.url
                                });
                            });
                            if (xhr.upload) {
                                xhr.upload.addEventListener('progress', evt => {
                                    if (evt.lengthComputable) {
                                        loader.uploadTotal = evt.total;
                                        loader.uploaded = evt.loaded;
                                    }
                                });
                            }
                        }
                        _sendRequest(file) {
                            const data = new FormData();

                            data.append('upload', file);
                            data.append('postType', 'advice');
                            this.xhr.send(data);
                        }
                    }

                    function MyCustomUploadAdapterPlugin(editor) {
                        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                            return new MyUploadAdapter(loader);
                        };
                    }

                    DecoupledEditor
                        .create(document.querySelector('#editor'), {
                            extraPlugins: [MyCustomUploadAdapterPlugin],
                            heading: {
                                options: [{
                                        model: 'paragraph',
                                        title: 'Paragraph',
                                        class: 'ck-heading_paragraph'
                                    },
                                    {
                                        model: 'heading2',
                                        view: 'h2',
                                        title: 'Heading 2',
                                        class: 'ck-heading_heading2'
                                    },
                                    {
                                        model: 'heading3',
                                        view: 'h3',
                                        title: 'Heading 3',
                                        class: 'ck-heading_heading3'
                                    },
                                    {
                                        model: 'heading4',
                                        view: 'h4',
                                        title: 'Heading 4',
                                        class: 'ck-heading_heading4'
                                    },

                                ]
                            },
                            mediaEmbed: {
                                previewsInData: true
                            }
                        })
                        .then(editor => {
                            const toolbarContainer = document.querySelector('#toolbar-container');
                            myCustomEditor = editor;
                            toolbarContainer.appendChild(editor.ui.view.toolbar.element);
                        })
                        .catch(error => {
                            console.error(error);
                        });
                </script>

            </div>

            <!-- Meta -->
            <div class="meta-box">
                <form id="post-data">
                    <div class="input-box">
                        <span>Image</span>
                        <input type="file" name="blogImage">
                    </div>
                    <div class="input-box">
                        <span>Title</span>
                        <input type="title" name="blogTitle" value="<?php echo $blogGet['blog_title'] ?>">
                    </div>
                    <div class="input-box">
                        <span>Category</span>
                        <select name="blogCategory">
                            <?php
                            $category = $db->prepare("SELECT * FROM categories WHERE category_type=? ORDER BY category_id DESC");
                            $category->execute(array('blog'));
                            $category_sel = $category->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($category_sel as $row) { ?>
                                <option value="<?php echo $row["category_id"]; ?>" <?php if ($blogGet['blog_category'] == $row['category_id']) {
                                                                                        echo 'selected';
                                                                                    } ?>><?php echo $row["category_name"]; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="input-box">
                        <span>Description</span>
                        <textarea name="blogDescription" id="" cols="30" rows="10"><?php echo $blogGet['blog_description'] ?></textarea>
                    </div>
                    <div class="btn-box">
                        <button class="primary-btn" id='update-btn' type='button'>Publish</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        $('.selected-page').removeClass('selected-page');
        $('.blog-page-btn').addClass('selected-page');

        // Blog Update
        $('#update-btn').on('click', function() {
            $(".overlay").fadeIn(5);
            $(".overlay").css('pointer-events', 'auto');

            var form = $('#post-data')[0]
            var formData = new FormData(form);
            var content = myCustomEditor.getData();

            formData.append('blogId', <?php echo $blogGet['blog_id'] ?>);
            formData.append('blogContent', content);
            formData.append('blogEdit', true);

            $.ajax({
                url: '<?php echo $adminUrl ?>/process/blog-process.php',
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
                        $('#blog-btn').click()
                    }
                }
            });
        })

        // Drop Image Load
        const dropArea = document.querySelector(".drag-image"),
            imagePreview = document.querySelector(".preview-box"),
            dragText = dropArea.querySelector("h6"),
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
