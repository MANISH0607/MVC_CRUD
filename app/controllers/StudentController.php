<?php
require 'core/Controller.php';

class StudentController extends Controller {

    public function index(){
        $student = $this->model("Student");
        $data = $student->all();
        $this->view("student/index", ['students'=>$data]);
    }

    public function create(){
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $student = $this->model("Student");
            $student->create($_POST['name'], $_POST['email']);
            header("Location: /?url=StudentController/index");
        }
        $this->view("student/create");
    }

    public function edit($id){
        $student = $this->model("Student");

        if($_SERVER['REQUEST_METHOD']=='POST'){
            $student->update($id,$_POST['name'],$_POST['email']);
            header("Location: /?url=StudentController/index");
        }

        $data = $student->find($id);
        $this->view("student/edit", ['student'=>$data]);
    }

    public function delete($id){
        $student = $this->model("Student");
        $student->delete($id);
        header("Location: /?url=StudentController/index");
    }
}
?>