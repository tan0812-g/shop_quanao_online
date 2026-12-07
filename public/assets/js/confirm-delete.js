document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const confirmDelete = confirm('Bạn có chắc chắn muốn xóa dữ liệu này không?');
            if (!confirmDelete) {
                e.preventDefault();
            }
        });
    });
});