<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Curriculum-aware planning. Never writes SIAKAD, approves SK, or sends WA. */
require_once __DIR__.'/jadwal/Jadwal_repository.php';
require_once __DIR__.'/jadwal/Jadwal_mysql_normalized_repository.php';
require_once __DIR__.'/jadwal/Jadwal_storage_factory.php';
require_once __DIR__.'/jadwal/Jadwal_upgrade.php';
require_once __DIR__.'/jadwal/Jadwal_planner.php';
class Jadwal_service {
    use Jadwal_upgrade, Jadwal_planner;
    const PROGRAMS=['S1 - Farmasi','S1 - Kimia'];
    public function __construct(){if(function_exists('get_instance')){$ci=&get_instance();$this->repository=Jadwal_storage_factory::fromCi($ci);}}
    public function scheduleStale($draft,$state){$sources=$draft['source_schedules']??(!empty($draft['source_schedule'])?[$draft['source_schedule']]:[]);foreach($sources as $source){$found=false;foreach($state['plans'] as $p)if($p['id']===$source['plan_id']){$found=true;if($p['status']!=='final'||$p['revision']!==$source['revision'])return true;}if(!$found)return true;}return false;}
    private $catalogCache=null;
    public function catalog(){
        if($this->catalogCache!==null)return $this->catalogCache;
        $raw=require APPPATH.'data/jadwal/catalog.php';
        // Support both PHP-array format (new) and JSON-string format (legacy)
        if(is_string($raw))$raw=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
        // Normalize indexed courses to associative
        if(isset($raw['courses'])&&is_array($raw['courses'])){
            $keys=['prodi','year','code','name','sks','semester','type','status','suggested_teachers'];
            foreach($raw['courses'] as &$c){
                if(isset($c[0])&&!isset($c['prodi'])){
                    $assoc=[];foreach($keys as $i=>$k)$assoc[$k]=$c[$i]??null;
                    $c=$assoc;
                }
            }unset($c);
        }
        // Normalize rooms: string list → object list
        if(isset($raw['rooms'])&&is_array($raw['rooms'])&&isset($raw['rooms'][0])&&is_string($raw['rooms'][0])){
            $raw['rooms']=array_map(fn($id)=>['id'=>$id,'name'=>$id,'capacity'=>40,'type'=>(stripos($id,'lab')!==false?'lab':'room'),'active'=>true,'facility'=>'','verified'=>true,'source'=>'SIAKAD','source_capacity'=>40,'source_name'=>$id,'campus'=>'Utama','unit'=>'FMIPA','location'=>'','review_note'=>'','physical_id'=>$id],$raw['rooms']);
        }
        return $this->catalogCache=$raw;
    }
    public function initial(){return $this->normalize(['revision'=>0,'plans'=>[],'rooms'=>$this->catalog()['rooms'],'preferences'=>[],'requests'=>[]]);}
    public function syncRooms($rooms){
        foreach($this->catalog()['rooms'] as $source){$found=false;
            foreach($rooms as &$room){if(strcasecmp($room['id'],$source['id'])!==0)continue;$found=true;
                $keep=$room;$room=array_replace($source,$room);
                if(($keep['name']??'')===$keep['id'])$room['name']=$source['name'];
                $room['physical_id']=$keep['physical_id']??$keep['id'];
                foreach(['source','source_capacity','source_name','unit','location','review_note'] as $key)$room[$key]=$source[$key];
                if(empty($keep['verified']))foreach(['name','capacity','campus','type','facility','verified'] as $key)$room[$key]=$source[$key];
                if(!$source['active']){$room['active']=false;$room['verified']=false;}
                break;
            }unset($room);if(!$found)$rooms[]=$source;
        }return $rooms;
    }
    public function directory(){return dirname(rtrim(FCPATH,'/\\')).'/sipesat_private/jadwal_'.substr(hash('sha256',FCPATH),0,16);}
    public function store(callable $action=null){
        $repo=$this->repository?:new Jadwal_json_repository($this->directory());
        if(!$action)return $this->normalize($repo->transact(fn()=>$this->initial()));
        return $repo->transact(fn()=>$this->initial(),function(&$state)use($action){$before=$state;$state=$this->normalize($state);$result=$action($state);$this->invalidateHolds($state);$this->protectHolds($state);$this->recordChange($state,$before);if($this->repository instanceof Jadwal_mysql_repository)$state['resource_locks']=$this->lockCells($state);return $result;});
    }
    public function recordChange(&$state,$before){
        $changes=[];$keyed=function($items,$field){$out=[];foreach($items as $key=>$value){$id=is_array($value)?($value['id']??($field==='preferences'?($value['user_id'].'|'.($value['period']??'')):$key)):$key;$out[$id]=$value;}return $out;};
        foreach(['plans','rooms','lecturers','name_links','preferences','requests','settings','room_decisions'] as $field){$old=$keyed($before[$field]??[],$field);$new=$keyed($state[$field]??[],$field);foreach(array_unique(array_merge(array_keys($old),array_keys($new))) as $key){$a=$old[$key]??null;$b=$new[$key]??null;if($a===$b)continue;
                if($field==='plans'&&$a&&$b){$ar=$keyed($a['rows'],'rows');$br=$keyed($b['rows'],'rows');unset($a['rows'],$b['rows']);$rowChanges=[];foreach(array_unique(array_merge(array_keys($ar),array_keys($br))) as $rid)if(($ar[$rid]??null)!==($br[$rid]??null))$rowChanges[$rid]=['before'=>$ar[$rid]??null,'after'=>$br[$rid]??null];$changes[$field][$key]=['before'=>$a,'after'=>$b,'rows'=>$rowChanges];}
                else $changes[$field][$key]=['before'=>$a,'after'=>$b];
            }}
        if(!$changes)return;
        $id=bin2hex(random_bytes(12));$event=['id'=>$id,'at'=>date('c'),'user_id'=>$this->actor['user_id'],'action'=>$this->actor['action'],'reason'=>$this->actor['reason']??'','changes'=>$changes];$state['audit_log'][]=$event;
        if(in_array($event['action'],['generate','finalize','reopen','restore','apply_simulation','activate_projection'],true))foreach($before['plans']??[] as $old)foreach($state['plans'] as $new)if($new['id']===$old['id']&&$new!==$old)$state['versions'][]=['id'=>$id.'-'.$old['id'],'plan_id'=>$old['id'],'at'=>$event['at'],'user_id'=>$event['user_id'],'label'=>$event['action'],'snapshot'=>$old];
    }
    public function text($v,$max=240){if(!is_string($v)&&!is_int($v))throw new InvalidArgumentException('Isian teks tidak valid.');return mb_substr(trim((string)$v),0,$max);}
    public function listText($v){if(!is_array($v)&&!is_string($v))throw new InvalidArgumentException('Daftar teks tidak valid.');if(is_array($v)&&count($v)>20)throw new InvalidArgumentException('Maksimal 20 nama dalam satu kegiatan.');if(!is_array($v))$v=preg_split('/[\r\n;]+/',(string)$v);return array_values(array_unique(array_filter(array_map(fn($x)=>$this->text($x,160),array_slice($v,0,20)))));}
    /** OBE Farmasi 2026: each semester offers one 2-SKS elective basket.
     * SIAKAD uses its current course codes; the supplied OBE workbook has older
     * codes, so matching by semester and course name avoids a false join.
     */
    private function electiveBasket($program,$curriculum,$semester,$course){
        if($program!=='S1 - Farmasi'||$curriculum!=='2026'||!in_array($semester,[4,5,6,7],true)||stripos((string)($course['status']??''),'Pilihan')===false)return null;
        $names=[
            4=>['Produksi dan Standardisasi Obat Bahan Alam','Farmasi Sosial','Toksikologi','Radiofarmasi','Teknologi Sediaan Farmasi dan Pangan Halal'],
            5=>['Keamanan Pangan','Metode Farmakologi Toksikologi-Farmasi Klinis','Nanoteknologi Farmasi','Bahan Alam Non Tumbuhan'],
            6=>['Analisis Biomedik','Farmakoepidemiologi','Sistem Penghantaran Obat','Metode Penelitian Bahan Alam'],
            7=>['Interaksi Obat','Nutraseutika','Farmasi Terapan'],
        ];
        $key=fn($name)=>preg_replace('/[^a-z0-9]+/','',strtolower((string)$name));
        foreach($names[$semester] as $name)if($key($course['name'])===$key($name))return 'OBE2026-FARMASI-S'.$semester;
        return null;
    }
    public function create($input){
        $program=$this->text($input['prodi']??'');if(!in_array($program,self::PROGRAMS,true))throw new InvalidArgumentException('Modul hanya untuk S1 Farmasi dan S1 Kimia.');
        $year=$this->integer($input['year']??2026,2026,2040);if($year<2026||$year>2040)throw new InvalidArgumentException('Tahun akademik tidak valid.');
        $parity=$input['parity']??'Genap';if(!in_array($parity,['Ganjil','Genap'],true))throw new InvalidArgumentException('Semester akademik tidak valid.');
        $curriculum=$this->text($input['curriculum']??'2026',4);$sem=$this->integer($input['semester']??2,1,12);
        if($sem<1||$sem>12||$sem%2!==($parity==='Genap'?0:1))throw new InvalidArgumentException('Semester mahasiswa tidak sesuai ganjil/genap.');
        $groups=$this->listText($input['groups']??['A']);if(!$groups||count($groups)>8)throw new InvalidArgumentException('Isi 1 sampai 8 kelas.');
        foreach($groups as $g)if(!preg_match('/^[A-Z0-9-]{1,12}$/D',$g))throw new InvalidArgumentException('Nama kelas memakai huruf kapital/angka.');
        $size=$this->integer($input['size']??40,1,300);if($size<1||$size>300)throw new InvalidArgumentException('Jumlah peserta 1 sampai 300.');
        $courses=array_values(array_filter($this->catalog()['courses'],fn($c)=>$c['prodi']===$program&&$c['year']===$curriculum&&$c['semester']===$sem));
        if(!$courses)throw new InvalidArgumentException('Mata kuliah semester ini belum tersedia pada katalog.');
        $rows=[];
        foreach($courses as $c)foreach($groups as $g){
            $lab=$c['type']==='Praktikum';$special=in_array($c['type'],['Praktik Kerja','Skripsi','Tugas Akhir'],true)||preg_match('/KKN|Tugas Akhir|Magang|Seminar Hasil/i',$c['name']);
            $basket=$this->electiveBasket($program,$curriculum,$sem,$c);$sks=$basket&&$c['sks']<=0?2:$c['sks'];
            $rows[]=['id'=>bin2hex(random_bytes(6)),'revision'=>1,'teacher_ids'=>[],'duration_source'=>'default','code'=>$c['code'],'name'=>$c['name'],'curriculum'=>$curriculum,'semester'=>$sem,'groups'=>[$g],'size'=>$size,'sks'=>$sks,'type'=>$lab?'lab':'theory','lab_requirement'=>'','enabled'=>strpos($c['status'],'Pilihan')===false&&!$special,'status_mk'=>$c['status'],'elective_basket'=>$basket,'elective_credit_source'=>$basket&&$c['sks']<=0?'OBE 2026: beban kelompok pilihan 2 SKS':null,'duration'=>$sks>0?($lab?180*(int)$sks:50*(int)$sks):0,'teachers'=>[],'suggested_teachers'=>$c['suggested_teachers'],'teacher_credits'=>[],'day'=>0,'start'=>'','room'=>'','week_from'=>1,'week_to'=>16,'locked'=>false,'choice_group'=>'','note'=>$special?'Kegiatan nonmingguan: atur manual jika diperlukan.':($basket?'Pilihan kurikulum untuk semester mendatang; akademik menentukan mata kuliah yang dibuka ketika angkatan mencapai semester ini.':'')];
        }
        return ['id'=>bin2hex(random_bytes(12)),'revision'=>1,'title'=>$program.' · Semester '.$sem.' · '.$parity.' '.$year,'prodi'=>$program,'year'=>$year,'parity'=>$parity,'curriculum'=>$curriculum,'semester'=>$sem,'rows'=>$rows,'status'=>'draft','rules'=>['days'=>[1,2,3,4,5,6],'start'=>'07:30','end'=>'17:00','break_enabled'=>false,'friday_break_enabled'=>true,'break_start'=>'12:00','break_end'=>'13:00','friday_start'=>'11:30','friday_end'=>'13:00','travel'=>30],'cohort'=>isset($input['cohort'])?$this->integer($input['cohort'],2000,2040):null,'projection'=>false,'created'=>date('c')];
    }
    public function minutes($v){if(!is_string($v)||!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D',(string)$v))throw new InvalidArgumentException('Waktu harus HH:MM.');return (int)substr($v,0,2)*60+(int)substr($v,3,2);}
    public function time($m){return sprintf('%02d:%02d',intdiv($m,60),$m%60);}
    public function updateRow($old,$in){
        if(!is_array($in))throw new InvalidArgumentException('Kegiatan harus berupa objek.');$priorDuration=$old['duration'];if(isset($in['choice_group'])&&$in['choice_group']!==$old['choice_group'])$old['choice_decision']=['by'=>$this->actor['user_id'],'at'=>date('c'),'reason'=>$this->actor['reason']??''];
        if(isset($in['teacher_ids'])){if(!is_array($in['teacher_ids'])||count($in['teacher_ids'])>20)throw new Jadwal_problem('INPUT_TIDAK_VALID','Identitas pengampu tidak valid.');$old['teacher_ids']=[];foreach($in['teacher_ids'] as $n=>$id)$old['teacher_ids'][$this->text($n,160)]=$this->text($id,40);}
        foreach(['teachers','groups'] as $key)if(isset($in[$key]))$old[$key]=$this->listText($in[$key]);
        foreach(['name','room','start','choice_group','note','lab_requirement'] as $key)if(isset($in[$key]))$old[$key]=$this->text($in[$key]);
        foreach(['size','duration','day','week_from','week_to'] as $key)if(isset($in[$key]))$old[$key]=$this->integer($in[$key],0,600);
        if(isset($in['duration'])&&(int)$in['duration']!==$priorDuration)$old['duration_source']='operator';
        foreach(['enabled','locked'] as $key)if(isset($in[$key])){if(!is_bool($in[$key]))throw new Jadwal_problem('INPUT_TIDAK_VALID','Pilihan aktif/kunci harus benar atau salah.');$old[$key]=$in[$key];}
        if(isset($in['teacher_credits'])){
            if(!is_array($in['teacher_credits']))throw new InvalidArgumentException('Alokasi SKS tidak valid.');
            $old['teacher_credits']=[];foreach($in['teacher_credits'] as $name=>$credit){if(!is_numeric($credit)||!is_finite((float)$credit)||$credit<0||$credit>20)throw new InvalidArgumentException('SKS ajar tidak valid.');$old['teacher_credits'][$this->text($name,160)]=(float)$credit;}
        }
        if(!$old['groups']||$old['day']<0||$old['day']>6||$old['duration']<0||$old['duration']>600||$old['size']<1||$old['size']>300||$old['week_from']<1||$old['week_to']>24||$old['week_from']>$old['week_to'])throw new InvalidArgumentException('Kelompok, peserta, durasi, hari, atau rentang minggu tidak valid.');
        foreach($old['groups'] as $g)if(!preg_match('/^[A-Z0-9-]{1,12}$/D',$g))throw new InvalidArgumentException('Kelas tidak valid.');
        if($old['start']!=='')$this->minutes($old['start']);
        if(!empty($old['locked'])&&(!$old['teachers']||!$old['day']||!$old['start']||!$old['room']||!trim($old['note']??'')))throw new InvalidArgumentException('Penugasan tetap memerlukan dosen, hari, jam, ruang, dan alasan pada catatan.');
        return $old;
    }
    private function roomMap($rooms){return array_column($rooms,null,'id');}
    private function overlap($a,$b){return max($a[0],$b[0])<min($a[1],$b[1]);}
    private function weeks($a,$b){return max($a['week_from'],$b['week_from'])<=min($a['week_to'],$b['week_to']);}
    public function pair($a,$b,$rooms,$rules){
        if(!$a['enabled']||!$b['enabled']||!$a['day']||$a['day']!==$b['day']||!$a['start']||!$b['start']||!$this->weeks($a,$b))return [];
        $sa=$this->minutes($a['start']);$sb=$this->minutes($b['start']);$ta=[$sa,$sa+$a['duration']];$tb=[$sb,$sb+$b['duration']];$overlap=$this->overlap($ta,$tb);$types=[];
        $taIds=[];$tbIds=[];foreach($a['teachers'] as $n)$taIds[]=$a['teacher_ids'][$n]??'name:'.$n;foreach($b['teachers'] as $n)$tbIds[]=$b['teacher_ids'][$n]??'name:'.$n;$sharedTeachers=array_intersect($taIds,$tbIds);
        if($overlap&&$sharedTeachers)$types[]='Dosen';
        $pa=$rooms[$a['room']]['physical_id']??$a['room'];$pb=$rooms[$b['room']]['physical_id']??$b['room'];
        if($overlap&&$pa&&$pa===$pb&&($rooms[$a['room']]['type']??'')!=='online')$types[]='Ruangan';
        $sameGroup=array_intersect($a['groups'],$b['groups'])&&($a['cohort_key']??$a['semester'])===($b['cohort_key']??$b['semester']);
        $choice=$a['choice_group']!==''&&$a['choice_group']===$b['choice_group'];
        if($overlap&&$sameGroup&&!$choice)$types[]='Kelas mahasiswa';
        $ca=$rooms[$a['room']]['campus']??'';$cb=$rooms[$b['room']]['campus']??'';
        $gap=max($ta[0],$tb[0])-min($ta[1],$tb[1]);
        if(!$overlap&&($sharedTeachers||($sameGroup&&!$choice))&&$ca&&$cb&&$ca!==$cb&&$gap<(int)$rules['travel'])$types[]='Jeda pindah kampus';
        return $types;
    }
    public function rowIssues($row,$rooms,$rules,$preferences=[]){
        if(!$row['enabled'])return [];$issues=[];
        if(!$row['teachers'])$issues[]='Dosen belum ditetapkan';
        if($row['duration']%self::CELL_MINUTES||($row['start']!==''&&$this->minutes($row['start'])%self::CELL_MINUTES))$issues[]='Durasi dan mulai harus kelipatan 5 menit';
        if($row['sks']<=0)$issues[]='SKS kurikulum 0: perlu verifikasi';
        if($row['type']==='lab'&&empty($row['lab_requirement']))$issues[]='Kebutuhan fasilitas praktikum belum ditetapkan';
        if($row['duration']<=0)$issues[]='Durasi belum ditetapkan';
        if(!$row['day']||!$row['start'])$issues[]='Belum dijadwalkan';
        $room=$rooms[$row['room']]??null;
        if(!$room)$issues[]='Ruangan belum dipilih';
        elseif(isset($room['active'])&&!$room['active'])$issues[]='Ruangan nonaktif atau masih sementara';
        else if($room['type']==='online'){if(!$this->roomRights($row,$room))$issues[]='Hak guna ruang untuk prodi belum dikonfirmasi';}
        else if($room['type']!=='online'){
            if(!$this->roomRights($row,$room))$issues[]='Hak guna ruang untuk prodi belum dikonfirmasi';
            if(empty($room['verified'])||empty($room['capacity'])||empty($room['campus']))$issues[]='Kapasitas/kampus ruang belum diverifikasi';
            if($room['capacity']<$row['size'])$issues[]='Kapasitas ruang kurang';
            if($room['type']!==$row['type'])$issues[]='Jenis ruang tidak sesuai';
            if($row['type']==='lab'&&(!isset($room['facility'])||$room['facility']!==($row['lab_requirement']??'')))$issues[]='Fasilitas laboratorium tidak sesuai';
        }
        if($row['day']&&$row['start']&&$row['duration']>0){
            $s=$this->minutes($row['start']);$e=$s+$row['duration'];
            if(!in_array($row['day'],$rules['days'],true)||$s<$this->minutes($rules['start'])||$e>$this->minutes($rules['end']))$issues[]='Di luar jam operasional';
            $bs=$this->minutes($row['day']===5?$rules['friday_start']:$rules['break_start']);$be=$this->minutes($row['day']===5?$rules['friday_end']:$rules['break_end']);
            if(($rules[$row['day']===5?'friday_break_enabled':'break_enabled']??true)!==false&&$this->overlap([$s,$e],[$bs,$be]))$issues[]='Beririsan waktu istirahat';
            foreach($preferences as $pref){
                if(!empty($pref['dosen_id'])?!in_array($pref['dosen_id'],array_values($row['teacher_ids']??[]),true):!in_array($pref['teacher'],$row['teachers'],true))continue;
                $windows=array_values(array_filter($pref['windows'],fn($w)=>(int)$w['day']===$row['day']&&$s>=$this->minutes($w['start'])&&$e<=$this->minutes($w['end'])));
                if(!$windows)$issues[]='Di luar ketersediaan '.$pref['teacher'];
            }
        }
        return array_values(array_unique($issues));
    }
    public function audit($plan,$state){
        $rooms=$this->roomMap($state['rooms']);$issues=[];$all=$this->contexts($plan,$state);$index=$this->buildIndex($all,$rooms);$seen=[];
        foreach($plan['rows'] as $raw){if(!$raw['enabled'])continue;$r=$this->identityRow($raw,$state,$plan);foreach(array_merge($this->identityIssues($r),$this->rowIssues($r,$rooms,$plan['rules'],$this->periodPreferences($state,$plan))) as $m)$issues[]=['rows'=>[$r['id']],'message'=>$m];
            foreach($this->nearby($r,$index,$rooms) as $other){if($other['_plan_id']===$plan['id']&&$other['id']===$r['id'])continue;$key=[$plan['id'].':'.$r['id'],$other['_plan_id'].':'.$other['id'].($other['_hold_id']??'')];sort($key);$key=implode('|',$key);if(isset($seen[$key]))continue;$seen[$key]=true;$rules=$plan['rules'];$rules['travel']=max($rules['travel'],$other['_travel']??0);foreach($this->pair($r,$other,$rooms,$rules) as $m)$issues[]=['rows'=>[$r['id'],$other['id']],'message'=>'Bentrok '.$m.' · '.($other['_plan_title']??'jadwal')];}
        }return $issues;
    }
    public function skDraft($plan,$rooms=[]){
        $groups=[];$totals=[];$expected=[];$seen=[];$roomMap=$this->roomMap($rooms);
        foreach($plan['rows'] as $row){if(!$row['enabled'])continue;
            $classes=$row['groups'];sort($classes);$courseKey=$row['code'].'|'.implode(',',$classes);
            $expected[$courseKey]=$row['sks'];
            foreach($row['teachers'] as $teacher){if(!isset($groups[$teacher]))$groups[$teacher]=['dosen'=>$teacher,'periode'=>$plan['year'].' '.$plan['parity'],'nip'=>'','nidn'=>'','rows'=>[]];
                $credit=$row['teacher_credits'][$teacher]??null;
                if(!is_numeric($credit)||$credit<=0)throw new RuntimeException('Isi SKS ajar setiap dosen pada '.$row['code'].'.');
                $totals[$courseKey]=($totals[$courseKey]??0)+(float)$credit;
                $key=$teacher.'|'.$courseKey;$label='minggu '.$row['week_from'].'-'.$row['week_to'];
                $day=['','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][$row['day']];
                $time=$row['start'].' - '.$this->time($this->minutes($row['start'])+$row['duration']).' ('.$label.')';$roomName=$roomMap[$row['room']]['name']??$row['room'];
                if(isset($seen[$key])){$i=$seen[$key];$target=&$groups[$teacher]['rows'][$i];$target['sks_ajar']+=(float)$credit;$target['hari'].='; '.$day;$target['waktu'].='; '.$time;$target['ruang'].='; '.$roomName;unset($target);}
                else{$seen[$key]=count($groups[$teacher]['rows']);$groups[$teacher]['rows'][]=['kode'=>$row['code'],'matakuliah'=>$row['name'],'sks_mk'=>$row['sks'],'sks_ajar'=>$credit,'semester'=>(string)$row['semester'],'kelas'=>implode(',',$classes),'prodi'=>$plan['prodi'],'hari'=>$day,'waktu'=>$time,'ruang'=>$roomName,'_credit_unverified'=>false];}
            }
        }
        foreach($expected as $key=>$sks)if(abs(($totals[$key]??0)-$sks)>.01)throw new RuntimeException('Jumlah SKS ajar seluruh tim/fase harus sama dengan SKS MK pada '.$key.'.');
        if(!$groups)throw new RuntimeException('Jadwal aktif kosong.');
        return array_values($groups);
    }
}
