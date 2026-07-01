@extends('layouts.app')

@section('title', 'Chatbot AI - Teknisi Laptop')

@section('extra-css')
    <script>
        window.tailwind = window.tailwind || {};
        window.tailwind.config = {
            darkMode: 'class',
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
@endsection

@section('content')
<div id="chatbotApp" class="dark">
    <div class="min-h-[calc(100vh-140px)] rounded-lg border border-slate-800 bg-slate-950 text-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-800 px-4 py-3 sm:px-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="text-lg font-semibold tracking-tight">Chatbot AI Teknisi Laptop</div>
                <div class="text-sm text-slate-400">Ketik keluhan, AI akan mengekstrak gejala yang relevan dari keluhan Anda.</div>
            </div>
            <div class="flex items-center gap-2">
                <a href="/user/chatbot/riwayat" class="inline-flex items-center gap-2 rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800">
                    <span>📜</span>
                    Riwayat Chatbot
                </a>
                <button
                    id="clearChatBtn"
                    type="button"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800"
                >
                    <span>♻️</span>
                    Bersihkan chat
                </button>
            </div>
        </div>

        <div class="px-3 py-3 sm:px-5">
            <div id="chatScroll" class="h-[55vh] overflow-y-auto rounded-md border border-slate-800 bg-slate-950/60 p-3 sm:h-[62vh]">
                <div id="chatMessages" class="space-y-3">
                    <div class="flex items-start gap-2">
                        <div class="mt-1 h-8 w-8 flex-none rounded-full bg-slate-800 grid place-items-center text-xs font-semibold">AI</div>
                        <div class="max-w-[85%] rounded-2xl rounded-tl-md border border-slate-800 bg-slate-900 px-4 py-3">
                            <div class="text-sm text-slate-200">
                                Tuliskan keluhan Anda, misalnya: <span class="font-semibold">"Laptop saya cepat panas dan sering mati sendiri"</span>.
                            </div>
                            <div class="mt-2 text-xs text-slate-400">Saya akan menampilkan daftar gejala yang terdeteksi.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <form id="chatForm" class="flex items-end gap-2" autocomplete="off">
                    <div class="flex-1">
                        <label for="chatInput" class="sr-only">Input chat</label>
                        <textarea
                            id="chatInput"
                            rows="1"
                            class="block w-full resize-none rounded-lg border border-slate-800 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-600 focus:outline-none"
                            placeholder="Tulis keluhan Anda..."
                        ></textarea>
                        <div class="mt-1 text-xs text-slate-500">Enter untuk kirim, Shift+Enter untuk baris baru.</div>
                    </div>
                    <button
                        id="sendBtn"
                        type="submit"
                        class="inline-flex h-10 items-center justify-center rounded-lg bg-slate-100 px-4 text-sm font-semibold text-slate-950 hover:bg-white disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
(() => {
    const endpoint = '/user/chatbot/extract-gejala';
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const form = document.getElementById('chatForm');
    const clearChatBtn = document.getElementById('clearChatBtn');
    const input = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');
    const messages = document.getElementById('chatMessages');
    const scroll = document.getElementById('chatScroll');

    const scrollToBottom = () => {
        scroll.scrollTop = scroll.scrollHeight;
    };

    const escapeHtml = (value) => {
        const div = document.createElement('div');
        div.innerText = String(value);
        return div.innerHTML;
    };

    const renderClarificationHtml = (clarification) => {
        if (!clarification || typeof clarification !== 'object' || !clarification.message) {
            return '';
        }

        const options = Array.isArray(clarification.options)
            ? clarification.options.map((option) => `
                <li class="flex items-start gap-2">
                    <span class="mt-[2px] text-emerald-400">•</span>
                    <span class="text-sm text-slate-100">${escapeHtml(option)}</span>
                </li>`).join('')
            : '';

        return `
            <div class="mt-4 rounded-2xl border border-slate-700 bg-slate-950/80 p-4 text-sm text-slate-100">
                <div class="font-semibold text-slate-100">${escapeHtml(clarification.message)}</div>
                <ul class="mt-3 space-y-2">${options}</ul>
                <div class="mt-3 text-slate-400">${escapeHtml(clarification.footer || 'Silakan jelaskan lebih detail.')}</div>
            </div>
        `;
    };

    const renderDiagnosisHtml = (diagnosis) => {
        if (!diagnosis || typeof diagnosis !== 'object' || !diagnosis.nama) {
            return '';
        }

        const confidence = typeof diagnosis.tingkat_kecocokan === 'number'
            ? diagnosis.tingkat_kecocokan.toFixed(2)
            : null;

        const solutionItems = Array.isArray(diagnosis.solusi)
            ? diagnosis.solusi.map((item) => `
                <li class="flex items-start gap-2">
                    <span class="mt-[2px] text-sky-300">•</span>
                    <span class="text-sm text-slate-100">${escapeHtml(item)}</span>
                </li>`).join('')
            : '';

        return `
            <div class="mt-4 rounded-2xl border border-emerald-500/20 bg-slate-900/90 p-4">
                <div class="text-sm font-semibold text-emerald-300">✓ Hasil Diagnosa Ditemukan</div>
                <div class="mt-3 text-base font-semibold text-slate-100">${escapeHtml(diagnosis.nama)}</div>
                ${confidence !== null ? `<div class="mt-1 text-[11px] text-slate-400">Tingkat keyakinan: ${escapeHtml(confidence)}%</div>` : ''}
                ${solutionItems ? `
                    <div class="mt-4 text-xs text-slate-400">Rekomendasi Perbaikan:</div>
                    <ul class="mt-2 space-y-1">${solutionItems}</ul>
                ` : ''}
            </div>
        `;
    };

    const initialPromptHtml = `
        <div class="text-sm text-slate-200">
            Tuliskan keluhan Anda, misalnya: <span class="font-semibold">"Laptop saya cepat panas dan sering mati sendiri"</span>.
        </div>
        <div class="mt-2 text-xs text-slate-400">Saya akan menampilkan daftar gejala yang terdeteksi.</div>
    `;

    const resetChat = () => {
        messages.innerHTML = '';
        addMessage({ role: 'ai', html: initialPromptHtml });
    };

    const addMessage = ({ role, html }) => {
        const isUser = role === 'user';

        const wrapper = document.createElement('div');
        wrapper.className = `flex items-start gap-2 ${isUser ? 'justify-end' : ''}`;

        const avatar = document.createElement('div');
        avatar.className = `mt-1 h-8 w-8 flex-none rounded-full grid place-items-center text-xs font-semibold ${isUser ? 'bg-slate-100 text-slate-950 order-2' : 'bg-slate-800 text-slate-100'}`;
        avatar.textContent = isUser ? 'U' : 'AI';

        const bubble = document.createElement('div');
        bubble.className = `max-w-[85%] rounded-2xl border px-4 py-3 text-sm ${
            isUser
                ? 'rounded-tr-md border-slate-200/10 bg-slate-100 text-slate-950 order-1'
                : 'rounded-tl-md border-slate-800 bg-slate-900 text-slate-100'
        }`;
        bubble.innerHTML = html;

        wrapper.appendChild(avatar);
        wrapper.appendChild(bubble);

        messages.appendChild(wrapper);
        scrollToBottom();

        return bubble;
    };

    const addLoading = () => {
        const bubble = addMessage({
            role: 'ai',
            html: `
                <div class="flex items-center gap-2">
                    <div class="h-2 w-2 rounded-full bg-slate-300/70 animate-pulse"></div>
                    <div class="h-2 w-2 rounded-full bg-slate-300/70 animate-pulse [animation-delay:150ms]"></div>
                    <div class="h-2 w-2 rounded-full bg-slate-300/70 animate-pulse [animation-delay:300ms]"></div>
                    <div class="text-xs text-slate-300">AI sedang menganalisa...</div>
                </div>
            `,
        });

        return bubble;
    };

    const normalizeResult = (data) => {
        if (Array.isArray(data)) {
            return { gejala: data, message: null, status: 200 };
        }

        if (data && typeof data === 'object') {
            return {
                gejala: Array.isArray(data.gejala) ? data.gejala : [],
                message: typeof data.message === 'string' ? data.message : null,
                status: typeof data.status === 'number' ? data.status : 200,
                diagnosis: data.diagnosis && typeof data.diagnosis === 'object' ? data.diagnosis : null,
                nlp_message: typeof data.nlp_message === 'string' ? data.nlp_message : null,
                needs_clarification: data.needs_clarification === true,
                options: Array.isArray(data.options) ? data.options : [],
                clarification: data.clarification && typeof data.clarification === 'object' ? data.clarification : null,
            };
        }

        return { gejala: [], message: null, status: 200, raw: data };
    };

    const isFallbackLocal = (result) => {
        // Backend akan mengisi nlp_message jika memakai fallback (rate limit/AI error/API key kosong).
        return typeof result?.nlp_message === 'string' && result.nlp_message.trim() !== '';
    };

    const getProbableCauses = (diagnosisName, gejala) => {
        const causeMap = {
            'Kerusakan Sistem Pendingin': [
                'Debu atau kotoran pada heatsink',
                'Thermal paste sudah kering',
                'Kipas pendingin tidak berputar optimal',
            ],
            'Kerusakan Baterai / Power Management': [
                'Baterai sudah aus atau menurun kapasitasnya',
                'Sistem manajemen daya tidak bekerja optimal',
                'Koneksi baterai atau charger bermasalah',
            ],
            'Kerusakan Motherboard': [
                'Komponen power atau chip utama bermasalah',
                'Sistem mengalami kegagalan boot atau blue screen',
                'Terjadi masalah pada jalur listrik internal motherboard',
            ],
            'Kerusakan Storage': [
                'HDD mengalami kerusakan mekanis',
                'Head baca/tulis tidak berfungsi normal',
                'Drive sulit terdeteksi karena masalah fisik',
            ],
            'Kerusakan SSD / NVMe': [
                'SSD/NVMe tidak dikenali oleh BIOS atau sistem',
                'Drive gagal berkomunikasi karena kerusakan hardware',
                'Koneksi drive ke motherboard bermasalah',
            ],
            'Kerusakan Adaptor / Charger': [
                'Adaptor tidak mengeluarkan tegangan stabil',
                'Port charger longgar atau rusak',
                'Kabel charger mengalami gangguan sambungan',
            ],
            'Kerusakan Mikrofon': [
                'Input audio tidak terdeteksi di sistem',
                'Koneksi atau modul mikrofon bermasalah',
                'Driver audio tidak mengakses mic dengan benar',
            ],
            'Kerusakan Kamera / Webcam': [
                'Driver kamera tidak berjalan atau tidak dikenali',
                'Modul kamera terputus atau tidak berfungsi',
                'Hardware webcam mengalami kerusakan',
            ],
        };

        if (causeMap[diagnosisName]) {
            return causeMap[diagnosisName];
        }

        if (gejala.length) {
            return gejala.slice(0, 3).map((item) => `Masalah terkait ${item.toLowerCase()}`);
        }

        return ['Masalah kemungkinan terjadi pada komponen terkait gejala di atas.'];
    };

    const renderTechnicianResponse = (userMessage, gejala, diagnosis, confidence, solusi, statusLabel) => {
        const gejalaItems = gejala
            .map((x) => `<li class="flex items-start gap-2"><span class="mt-[2px] text-emerald-400">•</span><span class="text-sm text-slate-100">${escapeHtml(x)}</span></li>`)
            .join('');

        const causes = Array.isArray(diagnosis?.penjelasan?.causes) && diagnosis.penjelasan.causes.length
            ? diagnosis.penjelasan.causes.map((item) => `
                <li class="flex items-start gap-2">
                    <span class="mt-[2px] text-sky-300">•</span>
                    <span class="text-sm text-slate-100">${escapeHtml(item)}</span>
                </li>`).join('')
            : getProbableCauses(diagnosis?.nama || '', gejala)
                .map((x) => `<li class="flex items-start gap-2"><span class="mt-[2px] text-sky-300">•</span><span class="text-sm text-slate-100">${escapeHtml(x)}</span></li>`)
                .join('');

        const explanationSteps = Array.isArray(diagnosis?.penjelasan?.check_steps) && diagnosis.penjelasan.check_steps.length
            ? diagnosis.penjelasan.check_steps.map((item) => `<li class="text-sm text-slate-100">${escapeHtml(item)}</li>`).join('')
            : `
                <li class="text-sm text-slate-100">Bersihkan ventilasi udara dan area kipas dari debu.</li>
                <li class="text-sm text-slate-100">Periksa apakah kipas berputar saat laptop menyala.</li>
                <li class="text-sm text-slate-100">Pantau suhu menggunakan aplikasi monitoring jika memungkinkan.</li>
            `;

        const confidenceLabel = diagnosis?.confidence_label ?? null;
        const confidenceText = confidenceLabel !== null
            ? escapeHtml(confidenceLabel)
            : confidence !== null
                ? `${escapeHtml(confidence)}%`
                : 'Tidak tersedia';

        const explanationRecommendations = Array.isArray(diagnosis?.penjelasan?.recommendations) && diagnosis.penjelasan.recommendations.length
            ? diagnosis.penjelasan.recommendations.map((item) => `
                <li class="flex items-start gap-2">
                    <span class="mt-[2px] text-slate-300">•</span>
                    <span class="text-sm text-slate-100">${escapeHtml(item)}</span>
                </li>`).join('')
            : '';

        const recommendationItems = solusi
            .map((x) => `<li class="flex items-start gap-2"><span class="mt-[2px] text-slate-300">•</span><span class="text-sm text-slate-100">${escapeHtml(x)}</span></li>`)
            .join('');

        return `
            <div class="space-y-4 text-sm text-slate-100">
                <div>
                    <div class="text-sm font-semibold text-slate-100">Ringkasan keluhan:</div>
                    <div class="mt-2 text-slate-200">${escapeHtml(userMessage)}</div>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-100">Saya mendeteksi beberapa gejala:</div>
                    <ul class="mt-2 space-y-1">${gejalaItems}</ul>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-100">Penyebab kemungkinan:</div>
                    <ul class="mt-2 space-y-1">${causes}</ul>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-100">Diagnosis sistem:</div>
                    <div class="mt-2 text-slate-200 font-semibold">${escapeHtml(diagnosis?.nama || 'Belum dapat memastikan diagnosis')}</div>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-100">Tingkat kecocokan:</div>
                    <div class="mt-2 text-slate-200">${confidenceText}</div>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-100">Langkah pengecekan awal:</div>
                    <ol class="mt-2 list-decimal space-y-1 pl-5 text-slate-100">${explanationSteps}</ol>
                </div>
                ${explanationRecommendations ? `
                    <div>
                        <div class="text-sm font-semibold text-slate-100">Rekomendasi perbaikan:</div>
                        <ul class="mt-2 space-y-1">${explanationRecommendations}</ul>
                    </div>
                ` : recommendationItems ? `
                    <div>
                        <div class="text-sm font-semibold text-slate-100">Rekomendasi perbaikan:</div>
                        <ul class="mt-2 space-y-1">${recommendationItems}</ul>
                    </div>
                ` : ''}
                <div class="text-[11px] text-slate-400">${escapeHtml(statusLabel)}</div>
            </div>
        `;
    };

    const renderAiResult = (result, userMessage) => {
        const gejala = Array.isArray(result?.gejala) ? result.gejala : [];
        const fallback = isFallbackLocal(result);

        const statusLabel = fallback
            ? '⚡ Analisa lokal aktif'
            : '🤖 Analisa AI berhasil';

        const diagnosis = result?.diagnosis && typeof result.diagnosis === 'object' ? result.diagnosis : null;
        const solusi = Array.isArray(diagnosis?.solusi) ? diagnosis.solusi : [];
        const confidence = typeof diagnosis?.tingkat_kecocokan === 'number' ? diagnosis.tingkat_kecocokan.toFixed(2) : null;
        const possibleDiagnoses = Array.isArray(result?.possible_diagnoses) ? result.possible_diagnoses : [];

        const clarification = result?.clarification || (result?.needs_clarification ? {
            message: result?.message ?? null,
            options: Array.isArray(result?.options) ? result.options : [],
            footer: 'Silakan pilih atau jelaskan lebih detail.',
        } : null);

        if (clarification) {
            return renderClarificationHtml(clarification);
        }

        if (gejala.length === 0) {
            return `
                <div class="text-sm text-slate-100">${escapeHtml(result?.message || 'Saya tidak menemukan gejala yang jelas dari input itu.')}</div>
                <div class="mt-2 text-[11px] text-slate-400">${escapeHtml(statusLabel)}</div>
            `;
        }

        if (!diagnosis) {
            return renderUnknownDiagnosisResponse(userMessage, gejala, possibleDiagnoses, statusLabel);
        }

        return renderTechnicianResponse(userMessage, gejala, diagnosis, confidence, solusi, statusLabel);
    };

    const renderUnknownDiagnosisResponse = (userMessage, gejala, possibleDiagnoses, statusLabel) => {
        const gejalaItems = gejala
            .map((x) => `<li class="flex items-start gap-2"><span class="mt-[2px] text-emerald-400">•</span><span class="text-sm text-slate-100">${escapeHtml(x)}</span></li>`)
            .join('');

        const candidateItems = Array.isArray(possibleDiagnoses) && possibleDiagnoses.length > 0
            ? possibleDiagnoses.map((name) => `
                <li class="flex items-start gap-2">
                    <span class="mt-[2px] text-sky-300">•</span>
                    <span class="text-sm text-slate-100">${escapeHtml(name)}</span>
                </li>`).join('')
            : `<li class="text-sm text-slate-100">Masalah tampak terkait gejala tersebut, tetapi database masih memerlukan detail tambahan.</li>`;

        return `
            <div class="space-y-4 text-sm text-slate-100">
                <div>
                    <div class="text-sm font-semibold text-slate-100">Ringkasan keluhan:</div>
                    <div class="mt-2 text-slate-200">${escapeHtml(userMessage)}</div>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-100">Gejala yang terdeteksi:</div>
                    <ul class="mt-2 space-y-1">${gejalaItems}</ul>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-100">Hasil sementara:</div>
                    <div class="mt-2 text-slate-200">Gejala berhasil dikenali, namun knowledge base belum cukup kuat untuk menentukan diagnosis yang pasti.</div>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-100">Kemungkinan kerusakan:</div>
                    <ul class="mt-2 space-y-1">${candidateItems}</ul>
                </div>
                <div>
                    <div class="text-sm text-slate-100">Coba tambahkan detail seperti kapan masalah muncul, apakah terjadi setelah update, atau gejala lain yang Anda lihat.</div>
                </div>
                <div class="text-[11px] text-slate-400">${escapeHtml(statusLabel)}</div>
            </div>
        `;
    };

    const setBusy = (busy) => {
        sendBtn.disabled = busy;
        input.disabled = busy;
    };

    const submitMessage = async (message) => {
        addMessage({ role: 'user', html: `<div>${escapeHtml(message)}</div>` });
        const loadingBubble = addLoading();

        try {
            setBusy(true);

            const res = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                },
                body: JSON.stringify({ message }),
            });

            const rawText = await res.text();
            let data = null;

            try {
                data = rawText ? JSON.parse(rawText) : null;
            } catch {
                data = rawText;
            }

            console.log('Chatbot backend response:', data);

            if (!res.ok) {
                const result = normalizeResult(data);
                const fallback = isFallbackLocal(result);

                if (fallback) {
                    loadingBubble.innerHTML = renderAiResult(result, message);
                    return;
                }

                loadingBubble.innerHTML = `
                    <div class="text-sm text-slate-100">AI gagal memproses permintaan. Coba lagi.</div>
                    <div class="mt-2 text-[11px] text-slate-400">Status: ${escapeHtml(String(res.status))}</div>
                `;
                return;
            }

            const result = normalizeResult(data);
            loadingBubble.innerHTML = renderAiResult(result, message);
        } catch (e) {
            loadingBubble.innerHTML = `<div class="text-sm">Terjadi error koneksi. Coba lagi.</div>`;
        } finally {
            setBusy(false);
            input.focus();
        }
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const message = String(input.value || '').trim();
        if (!message) return;

        input.value = '';
        input.style.height = 'auto';

        await submitMessage(message);
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.requestSubmit();
        }
    });

    input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 160) + 'px';
    });

    clearChatBtn.addEventListener('click', () => {
        resetChat();
        input.focus();
    });

    resetChat();
    scrollToBottom();
})();
</script>
@endsection
