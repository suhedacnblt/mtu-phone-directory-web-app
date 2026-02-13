
function openTab(event, tabName) {
    
    // Tüm içerikleri gizle
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => (content.style.display = 'none'));

    // Tüm düğmelerden "active" sınıfını kaldır
    const tabButtons = document.querySelectorAll('.tab-button');
    tabButtons.forEach(button => button.classList.remove('active'));

    // Seçilen sekmeyi göster ve düğmeyi aktif yap
    document.getElementById(tabName).style.display = 'block';
    event.currentTarget.classList.add('active');
}

