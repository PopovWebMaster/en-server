<?php 

namespace App\Http\Controllers\Page\Admin\Traits;

use App\Http\Controllers\Page\Admin\Traits\GetAudioCollectionByWordIdTrait;
use App\Http\Controllers\Page\Admin\Traits\GetDataOnUniquenessOfForeignWordTrait;
use App\Http\Controllers\Traits\GetAudioBase64Trait;
use App\Http\Controllers\Page\Admin\Traits\GetWordModelByIdTrait;
use App\Http\Controllers\Page\Admin\Traits\GetWordForeignValueFromModelTrait;

trait GetOneWordTrait{

    use GetWordModelByIdTrait;
    use GetWordForeignValueFromModelTrait;
    use GetAudioCollectionByWordIdTrait;
    use GetAudioBase64Trait;
    use GetDataOnUniquenessOfForeignWordTrait;

    public function GetOneWord( $props ){

        $wordId =           $props[ 'wordId' ];
        $keyName =          $props[ 'keyName' ];
        $lessonId =         $props[ 'lessonId' ];

        $fullInfo =         isset( $props[ 'fullInfo' ] )? $props[ 'fullInfo' ]: false;
        $POSListById =      isset( $props[ 'POSListById' ] )? $props[ 'POSListById' ]: false;
        $topicsListById =   isset( $props[ 'topicsListById' ] )? $props[ 'topicsListById' ]: false;

        $result = null;

        $wordModel = $this->GetWordModelById( $keyName, $wordId );

        if( $wordModel !== null ){

            $result = [];

            $foreign =              $this->GetWordForeignValueFromModel( $keyName, $wordModel );
            $ru =                   $wordModel->ru === null? '': $wordModel->ru;
            $transcription =        $wordModel->transcription === null? '': $wordModel->transcription;
            $part_of_speech_id =    $wordModel->part_of_speech_id;
            $topic_id =             $wordModel->topic_id;


            $mustSave = false;
            if( $POSListById !== false ){
                if( $part_of_speech_id !== null ){
                    if( isset( $POSListById[ $part_of_speech_id ] )){}else{
                        $part_of_speech_id = null;
                        $wordModel->part_of_speech_id = null;
                        $mustSave = true;
                    };
                };
            };

            if( $topicsListById !== false ){
                if( $topic_id !== null ){
                    if( isset( $topicsListById[ $topic_id ] ) ){}else{
                        $topic_id = null;
                        $wordModel->topic_id = null;
                        $mustSave = true;
                    };
                };
            };

            if( $mustSave ){
                $wordModel->save();
            };

            $audio = [];
            $audioCollection = $this->GetAudioCollectionByWordId( $keyName, $wordId );
            foreach( $audioCollection as $audioModel ){
                $name = $audioModel->file_name;

                $base64 = $this->GetAudioBase64([
                    'keyName' =>    $keyName,
                    'name' =>       $name,
                    'lessonId' =>   $lessonId,
                ]);

                if( $base64 === '' ){
                    $audioModel->delete();
                }else{
                    array_push( $audio, [
                        'name' => $name,
                        'base64' => $base64,
                    ] );
                };
            };

            $message = '';
            if( $fullInfo ){
                $uniqData = $this->GetDataOnUniquenessOfForeignWord([
                    'wordForeign' =>    $foreign,
                    'keyName' =>        $keyName,
                    'wordId' =>         $wordId,
                ]);
                $message = $uniqData[ 'message' ];
            };

            $result = [
                'id' =>                 $wordId,
                'foreign' =>            $foreign,
                'ru' =>                 $ru,
                'transcription' =>      $transcription,
                'keyName' =>            $keyName,
                'audio' =>              $audio,
                'part_of_speech_id' =>  $part_of_speech_id,
                'topic_id' =>           $topic_id,
                'message' =>            $message,
            ];

        };

        return $result;
        
    }


}


?>


