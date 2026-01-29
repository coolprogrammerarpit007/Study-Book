<form method="POST" action="/books">
    @csrf
    <input name="title" placeholder="Book title" required>

    <textarea id="editor" name="content_html"></textarea>

    <button type="submit">Save</button>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
ClassicEditor.create(document.querySelector('#editor'), {
    toolbar: [
        'heading','bold','italic',
        'bulletedList','numberedList',
        'insertTable','undo','redo'
    ]
});
</script>
