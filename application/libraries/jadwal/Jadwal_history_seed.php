<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/** Build reviewable draft proposals from read-only teaching references. */
final class Jadwal_history_seed {
    private static $index;
    private static function key($text){return preg_replace('/[^\pL\pN]+/u','',mb_strtolower((string)$text,'UTF-8'));}
    public static function departed($name){$key=self::key($name);return strpos($key,'muhammadnurabdillah')!==false||strpos($key,'risasusanti')!==false;}
    private static function person($text){$text=mb_strtolower((string)$text,'UTF-8');$text=preg_replace('/\b(?:prof|dr|drs|dra|apt|ir|hj|h)\.?\s*/u',' ',$text);$text=preg_replace('/\b(?:s\s*\.?\s*farm|m\s*\.?\s*farm|s\s*\.?\s*si|m\s*\.?\s*si|s\s*\.?\s*pd|m\s*\.?\s*pd|m\s*\.?\s*hum|m\s*\.?\s*res|ph\s*\.?\s*d|mars|m\s*\.?\s*eng)\b/u',' ',$text);return self::key($text);}
    private static function group($g){$g=strtoupper(trim((string)$g));return strlen($g)===1&&ctype_alpha($g)?(string)(ord($g)-64):(string)(int)$g;}
    private static function index(){
        if(self::$index!==null)return self::$index;
        self::$index=[];
        // Load built-in curated reference
        $sources=[require __DIR__.'/Jadwal_history_reference.php'];
        // Load comprehensive SIAKAD history 2016-2026 if available
        $siakadFile=__DIR__.'/Jadwal_history_reference_siakad_all.php';
        if(file_exists($siakadFile))$sources[]=require $siakadFile;
        foreach($sources as $rows){
            foreach($rows as $r){
                // Support both associative (curated) and indexed (siakad) format
                if(!isset($r['prodi'])&&isset($r[0]))$r=['prodi'=>$r[0],'curriculum'=>$r[1],'code'=>$r[2],'name'=>$r[3],'sks'=>$r[4],'group'=>$r[5],'teachers'=>$r[6],'parity'=>$r[7],'period'=>$r[8],'day'=>$r[9],'start'=>$r[10],'room'=>$r[11],'source'=>$r[12]];
                $base=$r['prodi'].'|';
                self::$index[$base.'name:'.self::key($r['name'])][]=$r;
                if(!empty($r['code']))self::$index[$base.'code:'.$r['code']][]=$r;
            }
        }
        return self::$index;
    }
    public static function enrich($plan,$state){
        $index=self::index();$people=[];foreach($state['lecturers'] as $d)if(!empty($d['active'])&&!self::departed($d['nama_tampil']))$people[self::person($d['nama_tampil'])][]=$d;
        $rooms=[];foreach($state['rooms'] as $room){foreach([$room['id'],$room['name']] as $label)$rooms[self::key($label)][$room['id']]=$room;}
        $stats=['teachers'=>0,'labs'=>0,'patterns'=>0,'unresolved'=>0];
        foreach($plan['rows'] as &$row){
            if(!$row['enabled']||$row['locked'])continue;$before=$row;
            // A legacy catalog may classify a named practicum as a theory course.
            // Preserve operator/source durations; correct only untouched defaults.
            if(preg_match('/\bpraktikum\b/iu',$row['name'])){
                $wasTheory=($row['type']??'')!=='lab';
                if($wasTheory)$row['type']='lab';
                if(($row['duration_source']??'default')==='default'&&$row['sks']>0&&($wasTheory||(int)($row['duration']??0)<=50*(float)$row['sks'])){
                    $row['duration']=(int)round(180*(float)$row['sks']);
                    $row['duration_source']='default';
                }
            }
            foreach($row['teachers'] as $teacher)if(self::departed($teacher)){unset($row['teacher_ids'][$teacher],$row['teacher_credits'][$teacher]);}
            $row['teachers']=array_values(array_filter($row['teachers'],fn($teacher)=>!self::departed($teacher)));
            $base=$plan['prodi'].'|';$pool=array_merge($index[$base.'code:'.$row['code']]??[],$index[$base.'name:'.self::key($row['name'])]??[]);
            $pool=array_filter($pool,fn($r)=>$r['period']<=(int)$plan['year']*10+($plan['parity']==='Genap'?2:1)&&((stripos($r['name'],'praktikum')!==false)===($row['type']==='lab')));
            $rank=function($r)use($row,$plan){return [($r['code']===$row['code']&&$r['curriculum']===$plan['curriculum'])?2:1,$r['parity']===$plan['parity']?1:0,(int)$r['period'],self::group($r['group'])===self::group($row['groups'][0]??'')?1:0];};
            usort($pool,fn($a,$b)=>$rank($b)<=>$rank($a));$chosen=null;
            foreach($pool as $source){$resolved=[];foreach($source['teachers'] as $raw){if(self::departed($raw))continue;$matches=$people[self::person($raw)]??[];if(count($matches)!==1){$resolved=[];break;}$d=$matches[0];$resolved[$d['nama_tampil']]=$d['id'];}
                if(!$row['teachers']&&$resolved){$row['teachers']=array_keys($resolved);$row['teacher_ids']=$resolved;if(count($resolved)===1)$row['teacher_credits']=[array_key_first($resolved)=>(float)$row['sks']];$chosen=$source;$stats['teachers']++;break;}
                if($row['teachers']&&$source['room']){$chosen=$source;break;}
            }
            if(!$row['teachers']){$resolved=[];foreach($row['suggested_teachers']??[] as $raw){if(self::departed($raw))continue;$matches=$people[self::person($raw)]??[];if(count($matches)===1)$resolved[$matches[0]['nama_tampil']]=$matches[0]['id'];}if(count($resolved)===1){$row['teachers']=array_keys($resolved);$row['teacher_ids']=$resolved;$row['teacher_credits']=[array_key_first($resolved)=>(float)$row['sks']];$stats['teachers']++;}}
            $historicalRoom=null;if($chosen&&$chosen['room']){$matches=array_values($rooms[self::key($chosen['room'])]??[]);if(count($matches)===1)$historicalRoom=$matches[0];}
            // Teaching assignments and usable room/time evidence can live in different archives.
            // Search independently instead of stopping at a teacher-only source record.
            $scheduleSource=null;$roomSource=null;
            $teacherKeys=array_map([self::class,'person'],$row['teachers']);
            foreach($pool as $candidate){
                $candidateTeachers=array_map([self::class,'person'],$candidate['teachers']);
                if($teacherKeys&&!array_intersect($teacherKeys,$candidateTeachers))continue;
                $candidateRoom=null;
                if(!empty($candidate['room'])){
                    $roomMatches=array_values($rooms[self::key($candidate['room'])]??[]);
                    if(count($roomMatches)===1){$possible=$roomMatches[0];
                        if(($row['type']!=='lab'||($possible['type']??'')==='lab')&&($possible['active']??true)&&empty($possible['placeholder']))$candidateRoom=$possible;
                    }
                }
                if(!$scheduleSource&&!empty($candidate['day'])&&preg_match('/^\d{2}:\d{2}$/',$candidate['start']??''))$scheduleSource=$candidate;
                if(!$roomSource&&$candidateRoom){$roomSource=$candidate;$historicalRoom=$candidateRoom;}
                if($scheduleSource&&$roomSource)break;
            }
            // Lab mappings explicitly confirmed by academic staff; room selection remains the solver's job.
            if($row['type']==='lab'){
                $confirmed=['praktikumanalisisfarmasilanjutan'=>'Lab01','praktikumfarmasifisika'=>'lab03','praktikumfarmasetikadasar'=>'lab03',
                    // Dipetakan dari data SIAKAD 20261 (audit 2026-11-18)
                    'praktikumanalisisfarmasidasar'=>'Lab01','praktikumanalisisfisikokimia'=>'Lab01',
                    'praktikumbotanifarmasi'=>'lab04','praktikumfarmakognosi'=>'lab02',
                    'praktikumteknologifarmasisolida'=>'lab03','praktikumfarmakokinetik'=>'lab03',
                    'praktikumanatomifisiologimanusia'=>'271','praktikumfarmasiklinik'=>'2',
                    'praktikumbiokimia'=>'385',
                    // Kimia: Labdasar1, Labdasar2, kim0
                    'praktikumkimiadasar'=>'Labdasar1','praktikumkimiaanorganik'=>'Labdasar1',
                    'praktikumisolasidansintesisenyawaorganik'=>'Labdasar1'];$id=$confirmed[self::key($row['name'])]??'';
                if($id){$matches=array_values($rooms[self::key($id)]??[]);if(count($matches)===1)$historicalRoom=$matches[0];}
                if(empty($row['lab_requirement'])&&$historicalRoom&&($historicalRoom['type']??'')==='lab'&&!empty($historicalRoom['facility'])){$row['lab_requirement']=$historicalRoom['facility'];$stats['labs']++;}
            }
            if($chosen||$scheduleSource||$roomSource){
                $preference=$row['historical_preference']??[];
                if(empty($preference['day'])&&$scheduleSource){$preference['day']=$scheduleSource['day'];$preference['start']=$scheduleSource['start'];$preference['time_source']=$scheduleSource['source'];}
                if(empty($preference['room'])&&$historicalRoom){$preference['room']=$historicalRoom['id'];$preference['room_source']=$roomSource['source']??'Pemetaan laboratorium akademik';}
                $preference+=['day'=>0,'start'=>'','room'=>'','source'=>$chosen['source']??$scheduleSource['source']??$roomSource['source'],'match'=>($chosen['code']??'')===$row['code']?'kode mata kuliah':'nama mata kuliah'];
                if($preference!==($row['historical_preference']??[])){$row['historical_preference']=$preference;$stats['patterns']++;}
            }

            if($row!==$before){$row['auto_proposal']=['source'=>$chosen['source']??'Riwayat pengampu pada katalog','status'=>'review','at'=>date('c')];if(stripos($row['note']??'','usulan')===false)$row['note']=trim(($row['note']??'').' Usulan dari riwayat; tinjau penugasan akademik.');$row['revision']=($row['revision']??1)+1;}
            if(!$row['teachers']||($row['type']==='lab'&&!$row['lab_requirement']))$stats['unresolved']++;
        }unset($row);return [$plan,$stats];
    }
}
