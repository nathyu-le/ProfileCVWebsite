const form = document.querySelector('#content');
if (form) {
    let dirty = false;
    form.addEventListener('input', () => { dirty = true; });
    form.addEventListener('invalid', event => { event.target.closest('details').open = true; }, true);
    form.addEventListener('submit', () => {
        dirty = false;
        const button = form.querySelector('button');
        button.disabled = true;
        button.textContent = 'Đang lưu…';
    });
    window.addEventListener('beforeunload', e => {
        if (dirty) { e.preventDefault(); e.returnValue = ''; }
    });
    for (const input of form.querySelectorAll('input[type=file]')) {
        const image = input.parentElement.querySelector('img');
        const original = image.src;
        input.onchange = () => {
            const file = input.files[0];
            if (image.src.startsWith('blob:')) URL.revokeObjectURL(image.src);
            image.src = file ? URL.createObjectURL(file) : original;
            input.setCustomValidity(file && file.size > 5242880 ? 'Chọn ảnh nhỏ hơn 5 MB.' : '');
        };
    }
}
