
## Hasil Akhir Praktikum 15

### Deployment Simulation
- Source code diambil dari tag v1.0-rc.
- Dependency PHP dan frontend dipasang.
- Environment simulasi menggunakan APP_ENV=production dan APP_DEBUG=false.
- Sebanyak 12 migration berhasil dijalankan.
- Seeder berhasil dijalankan.
- Storage link berhasil dibuat.
- Build frontend berhasil.
- Smoke test halaman login dan health check dilakukan melalui server lokal.

### Rollback Simulation
- Dibuat simulasi release bermasalah pada folder sementara.
- Source code dikembalikan ke tag v1.0-rc.
- File simulasi masalah berhasil dihilangkan.
- Status migration diperiksa kembali.
- Database tidak di-reset dalam simulasi rollback.

### Pengujian Final
- Feature test dijalankan kembali.
- Build frontend dijalankan kembali.
- Simulasi dilakukan secara lokal, bukan deployment ke server production.
