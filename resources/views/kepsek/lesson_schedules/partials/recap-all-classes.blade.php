<div x-data="recapDataHandler('{{ route('kepsek.lesson-schedules.recap-data', $scheduleSet) }}', @js($classNames))"
     x-init="fetchData()"
     class="bg-white shadow-sm sm:rounded-lg p-4 overflow-x-auto"
     x-cloak>

    <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
        📘 Rekap Jadwal Seluruh Kelas
        <span x-show="loading" class="text-sm text-gray-500 animate-pulse">Memuat...</span>
    </h3>

    @if(!empty($scheduleSet?->effective_start_date))
        <div class="text-center text-sm text-gray-600 font-medium mt-1 mb-2">
            Jadwal mulai efektif tanggal
            <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($scheduleSet->effective_start_date)->isoFormat('dddd, D MMMM Y') }}</span>
        </div>
    @else
        <div class="text-center text-sm text-gray-500 italic mt-1 mb-2">Jadwal belum dipublikasikan.</div>
    @endif

    <template x-if="error">
        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
            <span class="font-medium">Error!</span> <span x-text="error"></span>
        </div>
    </template>

    <template x-if="!loading && !error && workDays.length > 0">
        <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2 xl:grid-cols-3">
            <template x-for="day in workDays" :key="'recap-'+day">
                <div class="border rounded shadow-sm overflow-x-auto bg-white">
                    <div class="bg-gray-100 border-b px-4 py-2 font-semibold text-sm flex justify-between items-center">
                        <span x-text="weekdayName(day)"></span>
                        <span class="text-xs text-gray-500">Readonly</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-xs border border-gray-300 table-auto">
                            <thead class="bg-gray-50 text-gray-700 sticky top-0 z-10">
                                <tr>
                                    <th class="p-2 border w-20 text-center bg-white">Waktu</th>
                                    <template x-for="cid in Object.keys(allClassNames)" :key="'head-'+day+'-'+cid">
                                        <th class="p-1 border bg-white align-bottom"
                                            style="writing-mode: vertical-rl; transform: rotate(180deg); font-size: 11px; text-align:center; vertical-align: middle; height: 100px;">
                                            <div style="display:flex;align-items:center;justify-content:center;height:100%;">
                                                <span x-text="allClassNames[cid]"></span>
                                            </div>
                                        </th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="row in buildRecapRows(day)" :key="row.time">
                                    <tr>
                                        <td class="border text-center text-xs align-middle w-20 font-medium" x-text="row.time"></td>

                                        <template x-if="row.merged">
                                            <td :colspan="Object.keys(allClassNames).length"
                                                class="border text-center font-medium text-xs italic"
                                                :class="row.label.toLowerCase().includes('istirahat') ? 'bg-orange-50 text-orange-700' : 'bg-yellow-50 text-yellow-700'"
                                                x-text="row.label"></td>
                                        </template>

                                        <template x-if="!row.merged">
                                            <template x-for="(clsName, cid) in allClassNames" :key="'cell-'+day+'-'+row.time+'-'+cid">
                                                <td class="border text-center text-xs relative group"
                                                    :class="row.cells[cid]?.conflict ? 'bg-red-100 ring-1 ring-red-300' : ''"
                                                    :style="row.cells[cid] ? (row.cells[cid].conflict ? 'color:#991b1b;font-weight:700;' : 'color:'+row.cells[cid].color+';font-weight:600;') : 'color:#ccc;'">
                                                    <span x-text="row.cells[cid]?.display_code || '-'" class="text-[10px] sm:text-[11px] font-medium"></span>

                                                    <template x-if="row.cells[cid]">
                                                        <div class="absolute hidden group-hover:block bottom-full left-1/2 -translate-x-1/2 mb-1 bg-gray-900 text-white text-[11px] rounded px-2 py-1 whitespace-nowrap shadow-lg z-20 transition-opacity duration-150 opacity-0 group-hover:opacity-100">
                                                            <div x-text="row.cells[cid].teacher_name || 'Guru?'"></div>
                                                            <div x-text="row.cells[cid].subject_name || 'Mapel?'" class="text-gray-300"></div>
                                                            <template x-if="row.cells[cid]?.conflict">
                                                                <div class="text-red-300 font-semibold">Bentrok!</div>
                                                            </template>
                                                        </div>
                                                    </template>
                                                </td>
                                            </template>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>
        </div>
    </template>

    <template x-if="!loading && !error && teachersForLegend.length > 0">
        <div class="mt-6 border-t pt-4 text-sm">
            <h4 class="font-semibold mb-3 flex items-center gap-1">🧑‍🏫 <span>Keterangan Kode Guru & Mapel</span></h4>
            <div class="grid gap-x-8 gap-y-2 text-xs text-gray-800" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
                <template x-for="t in teachersForLegend" :key="'teachcode-'+t.id">
                    <div class="break-inside-avoid mb-2 leading-snug border-l-2 border-gray-200 pl-2">
                        <div class="font-semibold">
                            <span x-text="t.code + '.'"></span> <span x-text="t.full_name"></span>
                        </div>
                        <template x-if="t.subjects && t.subjects.length">
                            <ul class="ml-4 list-none text-gray-600">
                                <template x-for="s in t.subjects" :key="t.id+'-'+s.code">
                                    <li class="mt-0.5">
                                        <span class="font-semibold text-gray-500 w-5 inline-block" x-text="s.code + '.'"></span>
                                        <span x-text="s.name"></span>
                                    </li>
                                </template>
                            </ul>
                        </template>
                        <template x-if="!t.subjects || !t.subjects.length">
                            <div class="ml-4 text-gray-400 italic">Tidak ada mapel terhubung</div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <script>
        function recapDataHandler(fetchUrl, initialClassNames) {
            return {
                loading: true,
                error: null,
                allClassNames: initialClassNames || {},
                entries: [],
                teachersForLegend: [],
                workDays: [],
                startTime: '07:00:00',
                dayConfigs: {},

                async fetchData() {
                    this.loading = true; this.error = null;
                    try {
                        const response = await fetch(fetchUrl);
                        if (!response.ok) throw new Error(`Gagal memuat data (${response.status})`);
                        const data = await response.json();
                        this.allClassNames     = data.allClassNames || {};
                        this.entries           = data.entries || [];
                        this.teachersForLegend = data.teachersForLegend || [];
                        this.workDays          = (Array.isArray(data.workDays) ? data.workDays : [1,2,3,4,5]).map(Number).sort();
                        this.startTime         = data.startTime || '07:00:00';
                        this.dayConfigs        = data.dayConfigs || {};
                    } catch (err) {
                        this.error = err.message;
                        console.error('Fetch recap data error:', err);
                    } finally {
                        this.loading = false;
                    }
                },

                weekdayName(n){ return ['','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'][n]||n },
                subjectColor(teacherCode){ const h=(Number(teacherCode||1)*57)%360; return `hsl(${h} 85% 45%)`; },

                buildRecapRows(day){
                    const cfg   = this.dayConfigs[day] || { period_length_minutes: 40, periods_per_day: 10, breaks: [], events: [] };
                    const PL    = +cfg.period_length_minutes || 40;
                    const MAX   = +cfg.periods_per_day || 10;
                    const start = String(this.startTime).slice(0,5);

                    const byPeriod = {};
                    this.entries.forEach(e => { if(+e.weekday!==+day) return; const p=+e.period_start; (byPeriod[p] ||= []).push(e); });

                    const conflictMap = {};
                    Object.keys(byPeriod).forEach(p=>{
                        const countByTeacher={};
                        byPeriod[p].forEach(e=>{ const t=e.teacher_id; if(t) countByTeacher[t]=(countByTeacher[t]||0)+1; });
                        conflictMap[p]=countByTeacher;
                    });

                    const blocks=[...(cfg.events||[]).map(b=>({label:b.label||'Kegiatan',start:+b.start_period||1,dur:+b.duration||PL})),
                                  ...(cfg.breaks||[]).map(b=>({label:b.label||'Istirahat',start:+b.start_period||1,dur:+b.duration||PL}))].sort((a,b)=>a.start-b.start);

                    const addMin=(H,m)=>{const [h,mm]=H.split(':').map(Number);const d=new Date(2000,0,1,h,mm,0);d.setMinutes(d.getMinutes()+(+m||0));return `${String(d.getHours()).padStart(2,'0')}:${String(d.getMinutes()).padStart(2,'0')}`};

                    const rows=[]; let cursor=start;
                    for(let p=1;p<=MAX;p++){
                        const blk = blocks.find(b=>b.start===p);
                        if(blk){
                            const span = Math.max(1, Math.ceil(blk.dur/PL));
                            const t1 = cursor, t2 = addMin(t1, blk.dur);
                            rows.push({ merged:true, time:`${t1}-${t2}`, label:blk.label });
                            cursor = t2; for(let i=1;i<span;i++) cursor = addMin(cursor, PL);
                            p += (span-1);
                            continue;
                        }

                        const t1 = cursor, t2 = addMin(t1, PL);
                        const cells = {};
                        Object.keys(this.allClassNames).forEach(cid=>{
                            const e = (byPeriod[p]||[]).find(x=>+x.student_class_id===+cid);
                            if(!e) return;
                            const isConflict = !!(e.teacher_id && conflictMap[p]?.[e.teacher_id] > 1);
                            cells[cid] = {
                                display_code: e.display_code || '-',
                                teacher_name: e.teacher_name || 'Guru?',
                                subject_name: e.subject_name || 'Mapel?',
                                color: this.subjectColor(e.teacher_code),
                                conflict: isConflict
                            };
                        });

                        rows.push({ merged:false, time:`${t1}-${t2}`, cells });
                        cursor = t2;
                    }
                    return rows;
                }
            }
        }
    </script>
</div>
