function showAlert(type, message, redirectUrl = null) {
    let iconType = type === 'success' ? 'success' : 'error';

    Swal.fire({
        icon: iconType,
        title: message,
        confirmButtonText: 'OK'
    }).then(() => {
        // Nếu có URL thì chuyển trang
        if (redirectUrl) {
            window.location.href = redirectUrl;
        }
    });
}