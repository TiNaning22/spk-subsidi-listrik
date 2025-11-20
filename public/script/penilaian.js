function penilaianManager() {
    return {
        currentStep: 1,
        formData: {
            kandidat_id: 1,
            // Step 1: Kondisi Fisik
            luas_lantai: '',
            kualitas_dinding: '',
            fasilitas_bab: '',
            sumber_air: '',
            // Step 2: Ekonomi
            pendapatan: '',
            pekerjaan: '',
            aset_produktif: '',
            // Step 3: Konsumsi & Lainnya
            konsumsi_listrik: '',
            beban_tanggungan: '',
            kelompok_rentan: ''
        },

        // Options untuk setiap parameter
        luasLantaiOptions: [
            { value: '1', label: '< 8 m²', description: 'Sangat Sempit' },
            { value: '2', label: '8-10 m²', description: 'Sempit' },
            { value: '3', label: '10-15 m²', description: 'Cukup' },
            { value: '4', label: '> 15 m²', description: 'Luas' }
        ],

        dindingOptions: [
            { value: '1', label: 'Bambu/Kayu Bekas', description: 'Material sederhana dan tidak tahan lama' },
            { value: '2', label: 'Papan/Kayu', description: 'Material kayu yang lebih baik' },
            { value: '3', label: 'Semi Permanen', description: 'Setengah tembok, setengah kayu' },
            { value: '4', label: 'Tembok Permanen', description: 'Material tembok penuh' }
        ],

        fasilitasBABOptions: [
            { value: '1', label: 'Tidak Ada/Sungai', description: 'Tidak ada fasilitas khusus' },
            { value: '2', label: 'WC Umum/Bersama', description: 'Menggunakan fasilitas bersama' },
            { value: '3', label: 'WC Sendiri (Cubluk)', description: 'Fasilitas pribadi sederhana' },
            { value: '4', label: 'WC Sendiri (Septic)', description: 'Fasilitas pribadi modern' }
        ],

        sumberAirOptions: [
            { value: '1', label: 'Sungai/Air Permukaan', description: 'Sumber air alami' },
            { value: '2', label: 'Sumur Terbuka', description: 'Sumur tradisional' },
            { value: '3', label: 'Sumur Tertutup/Pompa', description: 'Sumur dengan pompa' },
            { value: '4', label: 'PDAM/Air Ledeng', description: 'Air bersih terlayani' }
        ],

        pendapatanOptions: [
            { value: '1', label: '< Rp 500.000', description: 'Pendapatan sangat rendah' },
            { value: '2', label: 'Rp 500.000 - 1 Juta', description: 'Pendapatan rendah' },
            { value: '3', label: 'Rp 1 - 2 Juta', description: 'Pendapatan menengah' },
            { value: '4', label: '> Rp 2 Juta', description: 'Pendapatan tinggi' }
        ],

        pekerjaanOptions: [
            { value: '1', label: 'Tidak Bekerja', description: 'Tidak memiliki pekerjaan tetap' },
            { value: '2', label: 'Buruh Harian/Serabutan', description: 'Pekerjaan tidak tetap' },
            { value: '3', label: 'Pedagang/Wiraswasta', description: 'Usaha mandiri kecil' },
            { value: '4', label: 'Pegawai Tetap/PNS', description: 'Pekerjaan tetap' }
        ],

        asetProduktifOptions: [
            { value: '1', label: 'Tidak Ada Aset', description: 'Tidak memiliki aset produktif' },
            { value: '2', label: 'Sepeda/Gerobak', description: 'Alat transportasi sederhana' },
            { value: '3', label: 'Sepeda Motor', description: 'Kendaraan pribadi' },
            { value: '4', label: 'Mobil/Alat Berat', description: 'Aset produktif bernilai tinggi' }
        ],

        konsumsiListrikOptions: [
            { value: '1', label: '< 50 kWh', description: 'Konsumsi sangat rendah' },
            { value: '2', label: '50-100 kWh', description: 'Konsumsi rendah' },
            { value: '3', label: '100-200 kWh', description: 'Konsumsi menengah' },
            { value: '4', label: '> 200 kWh', description: 'Konsumsi tinggi' }
        ],

        bebanTanggunganOptions: [
            { value: '1', label: '1-2 Orang', description: 'Tanggungan sedikit' },
            { value: '2', label: '3-4 Orang', description: 'Tanggungan standar' },
            { value: '3', label: '5-6 Orang', description: 'Tanggungan banyak' },
            { value: '4', label: '> 6 Orang', description: 'Tanggungan sangat banyak' }
        ],

        kelompokRentanOptions: [
            { value: '1', label: 'Tidak Ada', description: 'Tidak ada kelompok rentan' },
            { value: '2', label: 'Lansia (>60 Tahun)', description: 'Ada anggota lansia' },
            { value: '3', label: 'Disabilitas', description: 'Ada anggota disabilitas' },
            { value: '4', label: 'Lansia & Disabilitas', description: 'Kombinasi kelompok rentan' }
        ],

        alertState: {
            show: false,
            type: 'success',
            title: '',
            message: ''
        },

        get totalFields() {
            return 10;
        },

        get filledCount() {
            let count = 0;
            Object.keys(this.formData).forEach(key => {
                if (key !== 'kandidat_id' && this.formData[key] !== '') {
                    count++;
                }
            });
            return count;
        },

        get progress() {
            return Math.round((this.filledCount / this.totalFields) * 100);
        },

        nextStep() {
            if (this.isStepComplete(this.currentStep)) {
                this.currentStep++;
            }
        },

        previousStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
            }
        },

        isStepComplete(step) {
            switch(step) {
                case 1:
                    return this.formData.luas_lantai && this.formData.kualitas_dinding && 
                           this.formData.fasilitas_bab && this.formData.sumber_air;
                case 2:
                    return this.formData.pendapatan && this.formData.pekerjaan && 
                           this.formData.aset_produktif;
                case 3:
                    return this.formData.konsumsi_listrik && this.formData.beban_tanggungan && 
                           this.formData.kelompok_rentan;
                default:
                    return true;
            }
        },

        getStepDescription() {
            const descriptions = {
                1: 'Kondisi fisik rumah (4 parameter)',
                2: 'Profil ekonomi keluarga (3 parameter)',
                3: 'Pola konsumsi & demografi (3 parameter)',
                4: 'Review semua penilaian'
            };
            return descriptions[this.currentStep];
        },

        getOptionLabel(field) {
            const options = this[field + 'Options'];
            if (options && this.formData[field]) {
                const option = options.find(opt => opt.value === this.formData[field]);
                return option ? option.label : 'Belum diisi';
            }
            return 'Belum diisi';
        },

        calculateTotalScore() {
            let total = 0;
            Object.keys(this.formData).forEach(key => {
                if (key !== 'kandidat_id' && this.formData[key]) {
                    total += parseInt(this.formData[key]);
                }
            });
            return total;
        },

        getScoreInterpretation() {
            const score = this.calculateTotalScore();
            if (score <= 15) return 'Prioritas Tinggi - Kondisi sangat membutuhkan bantuan';
            if (score <= 25) return 'Prioritas Menengah - Kondisi cukup membutuhkan bantuan';
            return 'Prioritas Rendah - Kondisi relatif baik';
        },

        showAlert(type, title, message) {
            this.alertState = {
                show: true,
                type: type,
                title: title,
                message: message
            };
            
            const duration = type === 'success' ? 5000 : 8000;
            setTimeout(() => {
                if (this.alertState.show) {
                    this.alertState.show = false;
                }
            }, duration);
        },

        closeAlert() {
            this.alertState.show = false;
        },

        async submitPenilaian() {
            if (this.filledCount < this.totalFields) {
                this.showAlert('danger', 'Validasi Gagal!', 'Mohon lengkapi semua parameter penilaian sebelum menyimpan.');
                return;
            }

            try {
                const response = await fetch('/penilaian', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(this.formData)
                });

                const data = await response.json();

                if (data.success) {
                    this.showAlert('success', 'Berhasil!', 'Penilaian kandidat berhasil disimpan!');
                    setTimeout(() => {
                        window.location.href = '/admin/kandidat';
                    }, 1500);
                } else {
                    if (data.errors) {
                        let errorMsg = 'Validasi gagal:\n';
                        Object.values(data.errors).forEach(error => {
                            errorMsg += '- ' + error[0] + '\n';
                        });
                        this.showAlert('danger', 'Validasi Gagal!', errorMsg);
                    } else {
                        this.showAlert('danger', 'Gagal!', data.message || 'Gagal menyimpan penilaian');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                this.showAlert('danger', 'Error!', 'Terjadi kesalahan saat menyimpan penilaian');
            }
        }
    }
}