function shtoNeShporte(emri, cmimi, fotoja) {
    let shporta = JSON.parse(localStorage.getItem('shporta')) || [];
    let ekziston = shporta.find(item => item.emri === emri);
    
    if (ekziston) {
        ekziston.sasia += 1;
    } else {
        shporta.push({ emri: emri, cmimi: cmimi, fotoja: fotoja, sasia: 1 });
    }
    
    localStorage.setItem('shporta', JSON.stringify(shporta));

    alert('✅ ' + emri + ' u shtua në shportë');
}