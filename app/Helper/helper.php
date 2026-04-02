<?php
use Symfony\Component\HttpFoundation\Response;

    function responee($data=null,$status=0,$msg=''){
        return Response()->json([
            'data'=>$data,
            'status'=>$status,
            'msg'=>$msg
        ]);
    }

?>
