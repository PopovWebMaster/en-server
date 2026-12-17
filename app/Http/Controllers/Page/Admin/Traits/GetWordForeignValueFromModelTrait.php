<?php 

namespace App\Http\Controllers\Page\Admin\Traits;

trait GetWordForeignValueFromModelTrait{

    public function GetWordForeignValueFromModel( $keyName, $model ){

       $result = '';
        if( $keyName === 'EN' ){
            $result = $model->en === null? '': $model->en;
        }else if( $keyName === 'DE' ){
            $result = $model->de === null? '': $model->de;
        }else if( $keyName === 'CN' ){
            $result = $model->cn === null? '': $model->cn;
        }else if( $keyName === 'FR' ){
            $result = $model->fr === null? '': $model->fr;
        }else if( $keyName === 'ES' ){
            $result = $model->es === null? '': $model->es;
        }else if( $keyName === 'IT' ){
            $result = $model->it === null? '': $model->it;
        }else if( $keyName === 'GR' ){
            $result = $model->gr === null? '': $model->gr;
        }else if( $keyName === 'JP' ){
            $result = $model->jp === null? '': $model->jp;
        }else if( $keyName === 'KR' ){
            $result = $model->kr === null? '': $model->kr;
        }else if( $keyName === 'TR' ){
            $result = $model->tr === null? '': $model->tr;
        };
        return $result;
        
        
    }



}


?>


