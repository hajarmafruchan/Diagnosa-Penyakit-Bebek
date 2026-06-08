<x-app-layout>
	<x-slot name="title">Petunjuk Penggunaan </x-slot>
	<x-alert-error></x-alert-error>
	@if(session()->has('success'))
	<x-alert type="success" message="{{ session()->get('success') }}" />
	@endif
	<x-card>
		<x-slot name="option">
            <style>
                .petunjuk-fullscreen-wrapper {
                    background: #f6f8fc;
                }
                .petunjuk-container {
                    background: #fff;
                    border-radius: 0;
                    padding: 40px 5vw;
                    color: #333;
                    box-shadow: 0 4px 24px rgba(102, 126, 234, 0.10);
                    margin: 20px 0 0 0;
                    width: 100%;
                    max-width: none;
                }
                .petunjuk-title {
                    text-align: center;
                    font-size: 2.2rem;
                    font-weight: 700;
                    margin-bottom: 40px;
                    color: #5f2eea;
                    letter-spacing: 0.5px;
                }
                .petunjuk-list {
                    list-style: none;
                    padding: 0;
                    margin: 0;
                    display: flex;
                    flex-direction: column;
                    gap: 22px;
                }
                .petunjuk-list li {
                    display: flex;
                    align-items: center;
                    background: #fff;
                    border-radius: 12px;
                    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.08);
                    padding: 18px 24px;
                    font-size: 1.1rem;
                    color: #222;
                }
                .petunjuk-num {
                    background: #5f2eea;
                    color: #fff;
                    font-weight: bold;
                    width: 36px;
                    height: 36px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 1.2rem;
                    margin-right: 18px;
                    flex-shrink: 0;
                }
                @media (max-width: 767px) {
                    .petunjuk-container {
                        padding: 18px 5px;
                        margin-top: 18px;
                    }
                    .petunjuk-title {
                        font-size: 1.3rem;
                        margin-bottom: 18px;
                    }
                    .petunjuk-list li {
                        font-size: 0.98rem;
                        padding: 12px 10px;
                    }
                    .petunjuk-num {
                        width: 28px;
                        height: 28px;
                        font-size: 1rem;
                        margin-right: 10px;
                    }
                }
            </style>
            <div class="petunjuk-fullscreen-wrapper">
                <div class="petunjuk-container">
                    <h2 class="petunjuk-title">Petunjuk Penggunaan Sistem</h2>
                    <ol class="petunjuk-list">
                        <li><span class="petunjuk-num">1</span> Setelah anda login, anda dapat mengakses tombol diagnosa dengan menekan tombol diagnosa.</li>
                        <li><span class="petunjuk-num">2</span> Setelah masuk dalam menu diagnosa, anda dapat mengisi data gejala.</li>
                        <li><span class="petunjuk-num">3</span> Setelah pengisian data gejala, anda dapat mendiagnosa penyakit dengan menekan tombol diagnosa sekarang.</li>
                        <li><span class="petunjuk-num">4</span> Setelah anda mendiagnosa penyakit, maka akan muncul hasil diagnosa penyakit.</li>
                        <li><span class="petunjuk-num">5</span> Anda juga dapat melihat riwayat diagnosa penyakit pada menu riwayat diagnosa.</li>
                    </ol>
                </div>
            </div>
		</x-slot>
		
	</x-card>
</x-app-layout>