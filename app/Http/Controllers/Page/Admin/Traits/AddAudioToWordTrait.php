<?php 

namespace App\Http\Controllers\Page\Admin\Traits;

use Storage;

use App\Http\Controllers\ValidateTraits\ValidateLanguageKeyNameTrait;
use App\Http\Controllers\ValidateTraits\ValidateAudioFilesArrTrait;
// use App\Http\Controllers\Page\Admin\Traits\GetWordListTrait;

// use App\Http\Controllers\ValidateTraits\ValidateWordEnIdTrait; // <<<<<<
use App\Http\Controllers\ValidateTraits\ValidateWordIdTrait;


use App\Http\Controllers\ValidateTraits\ValidateLessonIdTrait;
use App\Http\Controllers\Page\Admin\Traits\CreateAudioFileTrait;

use App\Http\Controllers\Page\Admin\Traits\GetOneWordTrait;

use App\Models\WordEn;

trait AddAudioToWordTrait{

    use ValidateLanguageKeyNameTrait;
    // use ValidateWordEnIdTrait; // <<<<<<
    use ValidateWordIdTrait;

    use ValidateLessonIdTrait;
    use ValidateAudioFilesArrTrait;
    // use GetWordListTrait;
    use CreateAudioFileTrait;

    use GetOneWordTrait;

    public function AddAudioToWord( $request ){

        $result = [
            'ok' => false,
            'message' => '',
        ];

        $validateKeyName = $this->ValidateLanguageKeyName( $request );

        if( $validateKeyName[ 'ok' ] ){
            $validateLessonId = $this->ValidateLessonId( $request );
            if( $validateLessonId[ 'ok' ]){
                $validateFiles = $this->ValidateAudioFilesArr( $request );
                if( $validateFiles[ 'ok' ] ){
                    $validateWordId = $this->ValidateWordId( $request );
                    if( $validateWordId[ 'ok' ] ){

                        $keyName =          $validateKeyName[ 'value' ];
                        $lessonId =         $validateLessonId[ 'value' ];
                        $files =            $validateFiles[ 'value' ];
                        $foreignWordId =    $validateWordId[ 'value' ];
                        

                        for( $i = 0; $i < count( $files ); $i++ ){
                            $name = $files[ $i ][ 'name' ];
                            $base64 = $files[ $i ][ 'base64' ];

                            $res = $this->CreateAudioFile([
                                'keyName' =>            $keyName,
                                'word_foreign_id' =>    $foreignWordId, 
                                'name' =>               $name,
                                'base64' =>             $base64,
                                'lessonId' =>           $lessonId,
                            ]);

                        };

                        // $result[ 'wordList' ] = $this->GetWordList( $keyName, $lessonId, true );

                        $result[ 'oneWord' ] = $this->GetOneWord([
                            'wordId' =>     $foreignWordId,
                            'keyName' =>    $keyName,
                            'lessonId' =>   $lessonId,
                            'fullInfo' =>   true,
                        ]);

                        $result[ 'ok' ] = true;

                    }else{
                        $result[ 'message' ] = $validateWordId[ 'message' ];

                    };


                }else{
                    $result[ 'message' ] = $validateFiles[ 'message' ];
                };
            }else{
                $result[ 'message' ] = $validateLessonId[ 'message' ];
            };
        }else{
            $result[ 'message' ] = $validadeKeyName[ 'message' ];
        };

       
        

        return $result;
        
        
    }

}


?>


