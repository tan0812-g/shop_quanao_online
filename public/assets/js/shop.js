document.addEventListener('DOMContentLoaded', function () {
    const addCartBtn = document.querySelector('.btn-add-cart');
    const buyNowBtn = document.querySelector('.btn-buy-now');

    if (addCartBtn) {
        addCartBtn.addEventListener('click', function () {
            alert('Thêm vào giỏ hàng thành công');
        });
    }

    if (buyNowBtn) {
        buyNowBtn.addEventListener('click', function () {
            alert('Chức năng mua ngay sẽ được làm tiếp ở bước sau');
        });
    }
});