$routes->get('/mahasiswa', 'Mahasiswa::index');
$routes->get('/mahasiswa/getData', 'Mahasiswa::getData');
$routes->post('/mahasiswa/simpan', 'Mahasiswa::simpan');