<?php 

namespace App\Http\Controllers\Page\Admin\Traits;

use App\Http\Controllers\Page\Admin\Traits\GetPartOfSpeechListTrait;
use App\Http\Controllers\Page\Admin\Traits\GetTopicsListTrait;
use App\Http\Controllers\Page\Admin\Traits\GetOneWordTrait;

trait GetWordListTrait{

    use GetOneWordTrait;
    use GetPartOfSpeechListTrait;
    use GetTopicsListTrait;

    public function GetWordList( $keyName, $lessonId = null, $fullInfo = false ){

        $result = [];

        $POSList = $this->GetPartOfSpeechList();
        $POSListById = [];
        for( $i = 0; $i < count( $POSList ); $i++ ){
            $id = $POSList[$i][ 'id' ];
            $POSListById[ $id ] = true;
        };
        $topicsList = $this->GetTopicsList();
        $topicsListById = [];
        for( $i = 0; $i < count( $topicsList ); $i++ ){
            $id = $topicsList[$i][ 'id' ];
            $topicsListById[ $id ] = true;
        };

        $wordCollection = $this->GetWordCollectionByLessonId( $keyName, $lessonId );
        foreach( $wordCollection as $model ){

            $word_id =          $model->id;

            $oneWord = $this->GetOneWord([
                'wordId' =>         $word_id,
                'keyName' =>        $keyName,
                'lessonId' =>       $lessonId,
                'fullInfo' =>       $fullInfo,
                'POSListById' =>    $POSListById,
                'topicsListById' => $topicsListById,

            ]);

            array_push( $result, $oneWord );  



        };

        return $result;
        
        
    }


}


?>


