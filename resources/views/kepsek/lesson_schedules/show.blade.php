<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">
      Jadwal Pelajaran (Kepsek) — {{ auth()->user()->school->name ?? 'Sekolah' }}
    </h2>
  </x-slot>

  <style>
    .schedule-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:1rem}
    @media (max-width:640px){.md\:flex-nowrap{flex-wrap:wrap!important}}
    th[style*="writing-mode"]{line-height:1.1;height:110px;white-space:nowrap}
    table.min-w-full td{padding-top:2px;padding-bottom:2px}
    table.min-w-full th{text-align:center}
  </style>

  <div
    x-data="kepsekState(
      @js($scheduleSet?->only(['id','status']) ?? null),
      @js($dayConfigs ?? []),
      @js($teachers ?? []),
      @js($entries ?? []),
      @js($workDays ?? [1,2,3,4,5]),
      @js($startTime ?? '07:00:00'),
      @js(($classSubjects ?? collect())->toArray()),
      @js(($classNames ?? collect())->toArray()),
      @js($scheduleSet ? route('kepsek.lesson-schedules.recap-data', $scheduleSet) : null)
    )"
    x-init="init()"
    x-cloak
    class="space-y-3"
  >
    <div class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-gray-200 px-3 py-2 flex items-center gap-4">
      <div class="text-sm text-gray-600">Mode tampilan:</div>
      <div class="flex items-center border rounded-md overflow-hidden" data-role="mode-switch">
        <button @click="viewMode='class'"   :class="viewMode==='class'   ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-3 py-1.5 text-sm font-medium">Per Kelas</button>
        <button @click="viewMode='teacher'" :class="viewMode==='teacher' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-3 py-1.5 text-sm font-medium">Per Guru</button>
        <button @click="viewMode='recap'"   :class="viewMode==='recap'   ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-3 py-1.5 text-sm font-medium">Rekap</button>
      </div>
      <div class="ml-auto text-xs text-gray-500">Tanpa unduhan PDF</div>
    </div>

    <div class="text-right text-sm text-gray-600">
      Periode aktif: <span class="font-medium">{{ $periodLabel }}</span>
    </div>

    <div x-show="viewMode==='class'" x-cloak>
      @include('kepsek.lesson_schedules.partials.class-view')
    </div>

    <div x-show="viewMode==='teacher'" x-cloak>
      @include('kepsek.lesson_schedules.partials.teacher-view')
    </div>

    <div x-show="viewMode==='recap'" x-cloak>
      @include('kepsek.lesson_schedules.partials.recap-all-classes')
    </div>
  </div>

  @push('scripts')
  <script>
    window.kepsekState = function(set, dayConfigs, teachers, entries, workDays, startTime, classSubjects={}, classNames={}, recapUrl=null) {
      return {
        viewMode: 'class',
        startTime: startTime || '07:00:00',
        workDays: (Array.isArray(workDays)&&workDays.length?workDays:[1,2,3,4,5]).map(Number),
        configs: [],
        teachers: [],
        entries: [],
        classSubjectsByClass: classSubjects || {},
        allClassNames: classNames || {},
        recapUrl: recapUrl,
        activeClassId: null,
        activeTeacherId: null,
        loadingRecap: false,

        init(){
          this.configs = (dayConfigs||[]).map(c=>({
            weekday:c.weekday,
            period_length_minutes:Number(c.period_length_minutes)||40,
            periods_per_day:Number(c.periods_per_day)||10,
            breaks:Array.isArray(c.breaks)?c.breaks:[],
            events:Array.isArray(c.events)?c.events:[],
          }));
          this.teachers = Array.isArray(teachers)?teachers:[];
          this.entries  = Array.isArray(entries)?entries:[];

          const classIdsFromSubjects = Object.keys(this.classSubjectsByClass||{});
          const classIdsFromNames    = Object.keys(this.allClassNames||{});
          this.activeClassId   = (classIdsFromSubjects[0] ?? classIdsFromNames[0] ?? null);
          const firstTeacherEntry = this.entries.find(e => this.entryTeacherId(e));
          const firstTeacherId = this.teachers?.[0]?.id || (firstTeacherEntry ? this.entryTeacherId(firstTeacherEntry) : null) || null;
          this.activeTeacherId = firstTeacherId;

          this.$nextTick(()=>{
            this.buildGrid();
            this.renderTeacherPanel();
            this.renderTeacherGrid();
            this.fetchRecap();
          });

          this.$watch('activeClassId', ()=> this.buildGrid());
          this.$watch('activeTeacherId', ()=>{ this.renderTeacherPanel(); this.renderTeacherGrid(); });
          this.$watch('viewMode', v => { if(v==='recap') this.fetchRecap(); });
        },

        weekdayName(n){return['','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'][n]||n},
        timeAdd(base, minutes){const [H,M]=String(base||'07:00').slice(0,5).split(':').map(v=>+v||0);const d=new Date(2000,0,1,H,M,0);d.setMinutes(d.getMinutes()+(+minutes||0));return `${String(d.getHours()).padStart(2,'0')}:${String(d.getMinutes()).padStart(2,'0')}`},
        subjectColor(id){const h=(Number(id||1)*57)%360;return `hsl(${h} 85% 45%)`},
        classColor(id){const h=(Number(id||1)*37)%360;return `hsl(${h} 70% 40%)`},
        formatTeacherName(t){if(!t) return 'Guru?';let n=t.full_name||'Guru?';if(t.title_prefix?.trim()) n=t.title_prefix.trim()+' '+n; if(t.title_suffix?.trim()) n+=', '+t.title_suffix.trim(); return n;},
        entryTeacher(entry){return entry?.teacher || entry?.class_subject?.teacher || null;},
        entryTeacherId(entry){return entry?.teacher_id || entry?.class_subject?.teacher_id || null;},

        buildGrid(){
          const cfgMap={}; (this.configs||[]).forEach(c=>{cfgMap[c.weekday]={pl:+c.period_length_minutes||40,total:+c.periods_per_day||10,breaks:c.breaks||[],events:c.events||[]};});
          const mount=document.getElementById('kepsek-grid-wrapper'); if(!mount) return;
          mount.innerHTML='';

          const classId=Number(this.activeClassId);
          if(!classId){
            mount.innerHTML='<div class="text-sm text-gray-500">Belum ada kelas untuk ditampilkan.</div>';
            return;
          }

          const grouped={};
          (this.entries||[]).forEach(e=>{ if(+e.student_class_id!==classId) return; const d=+e.weekday; (grouped[d] ||= []).push(e);});
          Object.keys(grouped).forEach(d=>grouped[d].sort((a,b)=>a.period_start-b.period_start));

          const row=document.createElement('div'); row.className='schedule-grid';

          this.workDays.forEach(day=>{
            const cfg=cfgMap[day]||{pl:40,total:10,breaks:[],events:[]};
            const pl=+cfg.pl, total=+cfg.total;

            const occ={};
            [...(cfg.breaks||[]),(cfg.events||[])].flat().forEach(b=>{
              const start=+b.start_period||1, dur=+b.duration||pl, span=Math.max(1,Math.ceil(dur/pl));
              for(let i=0;i<span;i++){const p=start+i; if(p>=1&&p<=total){occ[p]=i===0?{type:'block',label:b.label||'Kegiatan',duration:dur}:{type:'skip'};}}
            });

            let actualMaxPeriod=total;
            (grouped[day]||[]).forEach(e=>{
              const p=+e.period_start; if(p>=1){
                occ[p]={type:'entry', entry:e};
                if(p>actualMaxPeriod) actualMaxPeriod=p;
              }
            });

            const showRows = total + Math.max(0, actualMaxPeriod-total);

            const col=document.createElement('div'); col.className='bg-white rounded border flex flex-col';
            const head=document.createElement('div'); head.className='px-3 py-2 border-b text-sm font-semibold flex justify-between';
            head.innerHTML=`<div>${this.weekdayName(day)}</div><div class="text-xs text-gray-500">${showRows} JP</div>`;
            col.appendChild(head);

            const body=document.createElement('div'); body.className='p-2 grid grid-cols-[auto_1fr] gap-2';

            const rail=document.createElement('div'); rail.className='space-y-1';
            let last=String(this.startTime).slice(0,5);
            for(let p=1;p<=showRows;p++){
              const cell=occ[p]; let dur=pl; if(cell?.type==='block' && p<=total) dur=cell.duration;
              const t1=last, t2=this.timeAdd(t1,dur);
              if(!(cell?.type==='skip')){ const t=document.createElement('div'); t.className=(cell?.type==='block'?'min-h-[3rem]':'h-12')+' text-[11px] text-gray-500 flex items-center justify-end pr-1 whitespace-nowrap'; t.textContent=`${t1}-${t2}`; rail.appendChild(t); }
              last=t2;
            }
            body.appendChild(rail);

            const slots=document.createElement('div'); slots.className='space-y-1';
            for(let p=1;p<=showRows;p++){
              const cell=occ[p];
              const slotEl=document.createElement('div');
              if(!cell){
                slotEl.className='h-12 flex items-center justify-between text-[11px] px-2 border rounded bg-white';
                slotEl.textContent=`Ke-${p}`;
              }else if(cell.type==='block' && p<=total){
                slotEl.className='min-h-[3rem] flex items-center text-[12px] px-2 border rounded bg-amber-100 text-amber-800';
                slotEl.textContent=cell.label||'Kegiatan';
              }else{
                const e=cell.entry;
                const bg=this.subjectColor(e.class_subject?.subject_id || e.class_subject?.subject?.id || 1);
                slotEl.className='h-12 border rounded p-1 flex items-center gap-1 text-white';
                slotEl.style.background=bg; slotEl.style.borderColor=bg;
                slotEl.innerHTML=`
                  <div class="flex-1 overflow-hidden">
                    <div class="text-[11px] font-semibold truncate">${this.formatTeacherName(this.entryTeacher(e))||'Guru?'}</div>
                    <div class="text-[11px] truncate">${e.class_subject?.subject?.name||'Mapel?'}</div>
                  </div>`;
              }
              slots.appendChild(slotEl);
            }
            body.appendChild(slots);
            col.appendChild(body);
            row.appendChild(col);
          });

          mount.appendChild(row);
        },

        renderTeacherPanel(){
          const mount=document.getElementById('kepsek-teacher-panel'); if(!mount) return; mount.innerHTML='';
          const tId=+this.activeTeacherId; if(!tId){ mount.innerHTML='<p class="text-sm text-gray-500">Pilih guru terlebih dahulu.</p>'; return; }

          const mappedCount={};
          (this.entries||[]).forEach(e=>{
            if(this.entryTeacherId(e)!==tId) return;
            const key=`${e.student_class_id}::${e.class_subject_id}`;
            mappedCount[key]=(mappedCount[key]||0)+1;
          });

          const cards=[];
          Object.keys(this.classSubjectsByClass||{}).forEach(cid=>{
            (this.classSubjectsByClass[cid]||[]).forEach(cs=>{
              if(+cs.teacher_id!==tId) return;
              const className=this.allClassNames[cid]||'Kelas ?';
              const subjName=cs.subject?.name||'Mapel ?';
              const need=+(cs.teacher_hours||cs.total_hours||0);
              const got=mappedCount[`${cid}::${cs.id}`]||0;

              const el=document.createElement('div');
              el.className='p-2 border rounded bg-gray-50 flex flex-col gap-0.5';
              el.innerHTML=`<div class="text-[13px] font-semibold truncate">${subjName}</div>
                            <div class="text-[12px] text-gray-600 truncate">${className}</div>
                            <div class="text-[11px]"><span class="text-gray-600">Terpetakan:</span> <b>${got}</b> / Total: ${need}</div>`;
              cards.push(el);
            });
          });
          if(!cards.length){ mount.innerHTML='<p class="text-sm text-gray-500">Guru ini belum terhubung ke mapel/kelas.</p>'; return; }
          cards.forEach(el=>mount.appendChild(el));
        },

        renderTeacherGrid(){
          const mount=document.getElementById('kepsek-teacher-grid'); if(!mount) return; mount.innerHTML='';
          const tId=+this.activeTeacherId; if(!tId){ mount.innerHTML='<p class="text-sm text-gray-500">Pilih guru terlebih dahulu.</p>'; return; }

          const cfgMap={}; (this.configs||[]).forEach(c=>{cfgMap[c.weekday]={pl:+c.period_length_minutes||40,total:+c.periods_per_day||10,breaks:c.breaks||[],events:c.events||[]};});
          const tEntries=(this.entries||[]).filter(e=>this.entryTeacherId(e)===tId);

          const row=document.createElement('div'); row.className='schedule-grid';
          this.workDays.forEach(day=>{
            const cfg=cfgMap[day]||{pl:40,total:10,breaks:[],events:[]}; const pl=+cfg.pl, total=+cfg.total;

            const occ={};
            [...(cfg.breaks||[]),(cfg.events||[])].flat().forEach(b=>{
              const start=+b.start_period||1, dur=+b.duration||pl, span=Math.max(1,Math.ceil(dur/pl));
              for(let i=0;i<span;i++){const p=start+i; if(p>=1&&p<=total){occ[p]=i===0?{type:'block',label:b.label||'Kegiatan',duration:dur}:{type:'skip'};}}
            });
            tEntries.forEach(e=>{ if(+e.weekday===day) occ[+e.period_start]={type:'entry',entry:e}; });

            const col=document.createElement('div'); col.className='bg-white rounded border flex flex-col';
            const head=document.createElement('div'); head.className='px-3 py-2 border-b text-sm font-semibold flex justify-between';
            head.innerHTML=`<div>${this.weekdayName(day)}</div><div class="text-xs text-gray-500">${total} JP</div>`;
            col.appendChild(head);

            const body=document.createElement('div'); body.className='p-2 grid grid-cols-[auto_1fr] gap-2';
            const rail=document.createElement('div'); rail.className='space-y-1';
            let last=String(this.startTime).slice(0,5);
            for(let p=1;p<=total;p++){
              const cell=occ[p]; let dur=pl; if(cell?.type==='block') dur=cell.duration;
              const t1=last, t2=this.timeAdd(t1,dur);
              if(!(cell?.type==='skip')){ const t=document.createElement('div'); t.className=(cell?.type==='block'?'min-h-[3rem]':'h-12')+' text-[11px] text-gray-500 flex items-center justify-end pr-1 whitespace-nowrap'; t.textContent=`${t1}-${t2}`; rail.appendChild(t); }
              last=t2;
            }
            body.appendChild(rail);

            const slots=document.createElement('div'); slots.className='space-y-1';
            for(let p=1;p<=total;p++){
              const cell=occ[p]; if(cell?.type==='skip') continue;
              const slot=document.createElement('div');
              if(!cell){
                slot.className='h-12 flex items-center justify-between text-[11px] px-2 border rounded bg-white';
                slot.textContent=`Ke-${p}`;
              }else if(cell.type==='block'){
                slot.className='min-h-[3rem] flex items-center text-[12px] px-2 border rounded bg-amber-100 text-amber-800';
                slot.textContent=cell.label||'Kegiatan';
              }else{
                const e=cell.entry, bg=this.subjectColor(e.class_subject?.subject_id || e.class_subject?.subject?.id || 1);
                const classClr=this.classColor(e.student_class_id);
                const className=this.allClassNames[e.student_class_id]||'Kelas ?';
                const subj=e.class_subject?.subject?.name||'Mapel?';
                slot.className='h-12 border rounded p-1 pl-2 flex items-center gap-1 text-white';
                slot.style.background=bg; slot.style.borderColor=bg; slot.style.boxShadow=`inset 4px 0 0 0 ${classClr}`;
                slot.innerHTML=`<div class="flex-1 overflow-hidden"><div class="text-[11px] font-semibold truncate">${subj}</div><div class="text-[10px] opacity-90 truncate">${className}</div></div>`;
              }
              slots.appendChild(slot);
            }
            body.appendChild(slots);
            col.appendChild(body);
            row.appendChild(col);
          });
          mount.appendChild(row);
        },

  async fetchRecap(){
    if(!this.recapUrl) return;

    this.loadingRecap = true;
    try{
      const res  = await fetch(this.recapUrl, {headers:{'X-Requested-With':'XMLHttpRequest'}});
      const json = await res.json();

      const wrap = document.getElementById('kepsek-recap-wrapper');
      if(!wrap) return;
      wrap.innerHTML = '';

      // data dasar
      const allClasses  = json.allClassNames || {};
      const classIds    = Object.keys(allClasses);
      const workDays    = (json.workDays || this.workDays || [1,2,3,4,5]).map(Number);
      const startTime   = (json.startTime || this.startTime || '07:00:00').slice(0,5);
      const dayCfgMap   = json.dayConfigs || {}; // keyed by weekday
      const entries     = Array.isArray(json.entries) ? json.entries : [];

      // index entries -> by (weekday -> period -> class_id -> list)
      const idx = {};
      for(const e of entries){
        const d = +e.weekday, p = +e.period_start, c = String(e.student_class_id);
        (((idx[d] ||= {})[p] ||= {})[c] ||= []).push(e);
      }

      // helper: time add minutes
      const addMin = (hhmm, m) => {
        const [H,M] = String(hhmm).split(':').map(n=>+n||0);
        const d = new Date(2000,0,1,H,M,0); d.setMinutes(d.getMinutes()+(+m||0));
        return String(d.getHours()).padStart(2,'0') + ':' + String(d.getMinutes()).padStart(2,'0');
      };

      // render satu tabel per hari
      for(const d of workDays){
        const cfg   = dayCfgMap[d] || {};
        const jp    = Number(cfg.periods_per_day)||10;
        const plen  = Number(cfg.period_length_minutes)||40;

        const section = document.createElement('div');

        // judul hari
        const title = document.createElement('div');
        title.className = 'font-semibold text-gray-800 mb-2';
        title.textContent = ['','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'][d] || `Hari ${d}`;
        section.appendChild(title);

        // tabel
        const table = document.createElement('table');
        table.className = 'min-w-full border text-[12px]';
        table.innerHTML = `
          <thead class="bg-gray-50">
            <tr>
              <th class="border px-2 py-1 w-28 text-left">Waktu</th>
              ${classIds.map(cid => `
                <th class="border px-2 py-1 align-bottom text-center" style="writing-mode: vertical-rl; transform: rotate(180deg); white-space: nowrap;">
                  ${allClasses[cid]}
                </th>`).join('')}
            </tr>
          </thead>
          <tbody></tbody>
        `;
        const tbody = table.querySelector('tbody');

        // baris per periode
        let tStart = startTime;
        for(let p=1; p<=jp; p++){
          const tEnd = addMin(tStart, plen);
          const tr = document.createElement('tr');

          // kolom waktu
          const tdTime = document.createElement('td');
          tdTime.className = 'border px-2 py-1 text-gray-700 whitespace-nowrap';
          tdTime.textContent = `${tStart}-${tEnd}`;
          tr.appendChild(tdTime);

          // kolom per kelas
          for(const cid of classIds){
            const td = document.createElement('td');
            td.className = 'border px-1 py-1 text-center align-top';
            const items = (((idx[d]||{})[p]||{})[cid]) || [];

            // tampilkan kode "tcode.scode" (atau ‘—’ bila kosong)
            if(items.length){
              td.innerHTML = items
                .map(e => `<span class="inline-block px-1 leading-tight">${e.display_code || '-'}</span>`)
                .join(' ');
            }else{
              td.innerHTML = '<span class="text-gray-400">—</span>';
            }
            tr.appendChild(td);
          }

          tbody.appendChild(tr);
          tStart = tEnd;
        }

        section.appendChild(table);
        wrap.appendChild(section);
      }
    } finally {
      this.loadingRecap = false;
    }
  }
      }
    }
  </script>
  @endpush
</x-app-layout>
