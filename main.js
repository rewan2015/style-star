// يمكنك إضافة أي تفاعلات هنا
document.addEventListener('DOMContentLoaded', function() {
    console.log('تم تحميل الصفحة بنجاح');
    
    // مثال: إضافة منتج إلى السلة
    const addToCartButtons = document.querySelectorAll('.product-card button');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            alert('تمت إضافة المنتج إلى السلة');
        });
    });
});