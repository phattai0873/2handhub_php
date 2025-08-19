function showAlert(icon, text, timer = 1500, redirectUrl = null) {
    Swal.fire({
        icon: icon,
        title: text,
        showConfirmButton: false,
        timer: timer
    }).then(() => {
        if (redirectUrl) {
            window.location.href = redirectUrl;
        }
    });
}


function showConfirm(icon, text, confirmText = 'Đồng ý', cancelText = 'Hủy') {
    return Swal.fire({
        icon: icon,
        title: text,
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: cancelText
    });
}

function Addcart(productId) {
    fetch(`/2handhub/publics/index.php?folder=user&controller=cart&action=add&id=${productId}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: 'Sản phẩm đã được thêm vào giỏ hàng!',
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            if (data.message === 'Vui lòng đăng nhập') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Chưa đăng nhập',
                    text: data.message,
                    showCancelButton: true,
                    confirmButtonText: 'Đăng nhập',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/2handhub/publics/index.php?folder=auth&controller=login&action=index';
                    }
                });
            } else {
                Swal.fire('Lỗi', data.message, 'error');
            }
        }
    })
    .catch(err => {
        console.error(err);
        Swal.fire('Lỗi', 'Đã xảy ra lỗi, vui lòng thử lại', 'error');
    });

    return false;
}


function buynow(productId) {

    fetch(`/2handhub/publics/index.php?folder=user&controller=cart&action=add&id=${productId}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/2handhub/publics/index.php?folder=user&controller=cart&action=index&id=' + productId + '&buyNow=1';
        } else {
            if (data.message === 'Vui lòng đăng nhập') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Chưa đăng nhập',
                    text: data.message,
                    showCancelButton: true,
                    confirmButtonText: 'Đăng nhập',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/2handhub/publics/index.php?folder=auth&controller=login&action=index';
                    }
                });
            } else {
                Swal.fire('Lỗi', data.message, 'error');
            }
        }
    })
    .catch(err => {
        console.error(err);
        Swal.fire('Lỗi', 'Đã xảy ra lỗi, vui lòng thử lại', 'error');
    });

    return false;
}

function applySweetConfirm(selector, icon, text, confirmText = 'Đồng ý', cancelText = 'Hủy') {
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(selector).forEach(form => {
            form.addEventListener("submit", function (e) {
                e.preventDefault();
                Swal.fire({
                    icon: icon,
                    text: text,
                    showCancelButton: true,
                    confirmButtonText: confirmText,
                    cancelButtonText: cancelText
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
}


function checkLoginAndAddToCart(e, isLoggedIn, productId) {
    if (!isLoggedIn) {
        Swal.fire({
            icon: 'warning',
            title: 'Bạn chưa đăng nhập',
            text: 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.',
            confirmButtonText: 'Đăng nhập'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/2handhub/publics/index.php?folder=auth&controller=login&action=index';
            }
        });
        return;
    }

    const quantity = e.target.closest("form").querySelector("#quantity").value;

    Swal.fire({
        icon: 'success',
        title: 'Thành công',
        text: 'Sản phẩm đã được thêm vào giỏ hàng!'
    }).then(() => {
        window.location.href = `/2handhub/publics/index.php?folder=user&controller=cart&action=add&id=${productId}&quantity=${quantity}`;
    });
}

function buyNow(event, isLoggedIn, productId) {
    event.preventDefault();

    if (!isLoggedIn) {
        window.location.href = "/2handhub/publics/index.php?folder=auth&controller=login&action=index";
        return;
    }

    let form = document.querySelector('#form-add-to-cart');
    form.action = `/2handhub/publics/index.php?folder=user&controller=cart&action=add&id=${productId}&buyNow=1`;
    form.submit();
}