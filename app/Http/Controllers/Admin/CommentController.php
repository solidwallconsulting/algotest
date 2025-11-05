<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use App\Models\Comment;
use Hash;
use Validator;
use Auth;

class CommentController extends Controller
{
    
    function create(Request $request){
        //Validate Inputs
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'content'=>'required',
        ]);
        $comment = new Comment();
        $comment->name = $request->name;
        $comment->email = $request->email;
        $comment->content = $request->content;
        $comment->hidden = 1;
        if( $comment->save()){
            return redirect()->back()->with('success','Commentaire est enregister avec succés');
        }else{
            return redirect()->back()->with('fail','Something went wrong, failed to register');
        }
    }
    function comments(){
        $comments=Comment::orderBy('id', 'DESC')->paginate(10);
        return view('dashboard.admin.comments.avis', ['comments' => $comments]);   
    }
    function showComment($id){
        $comment=Comment::where('id', $id)->first();
        if($comment->hidden == 1)
        { $comment->hidden = 0;}
        else
        {$comment->hidden = 1;}
        $comment->save();
        return redirect('admin/comments')->with( 'success', 'La visibilité du commentaire est changer avec succès.' );  
    }
    public function deleteComment($id)
    {   
        try {
            $comment=Comment::where('id', $id)->first();
        } catch (ModelNotFoundException $e) {
            return redirect('admin/comments')->with( 'danger', "Commentaire n'existe pas." );
        }
        $comment->delete();
        return redirect('admin/comments')->with( 'success', 'Commentaire supprimé avec succès.' );  
    }

    
}
