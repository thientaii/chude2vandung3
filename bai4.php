<?php

// 1. Tạo danh sách 20 sinh viên
$students = [
["ten"=>"Nguyen Van A","ngaysinh"=>"2000-01-01","gioitinh"=>"Nam","toan"=>8,"van"=>7,"anh"=>9],
["ten"=>"Tran Thi B","ngaysinh"=>"2000-02-02","gioitinh"=>"Nu","toan"=>9,"van"=>8,"anh"=>9],
["ten"=>"Le Van C","ngaysinh"=>"2000-03-03","gioitinh"=>"Nam","toan"=>6,"van"=>7,"anh"=>6],
["ten"=>"Pham Thi D","ngaysinh"=>"2000-04-04","gioitinh"=>"Nu","toan"=>7,"van"=>8,"anh"=>7],
["ten"=>"Hoang Van E","ngaysinh"=>"2000-05-05","gioitinh"=>"Nam","toan"=>5,"van"=>6,"anh"=>7],
["ten"=>"Nguyen Thi F","ngaysinh"=>"2000-06-06","gioitinh"=>"Nu","toan"=>8,"van"=>8,"anh"=>8],
["ten"=>"Tran Van G","ngaysinh"=>"2000-07-07","gioitinh"=>"Nam","toan"=>7,"van"=>6,"anh"=>7],
["ten"=>"Le Thi H","ngaysinh"=>"2000-08-08","gioitinh"=>"Nu","toan"=>9,"van"=>9,"anh"=>8],
["ten"=>"Pham Van I","ngaysinh"=>"2000-09-09","gioitinh"=>"Nam","toan"=>6,"van"=>7,"anh"=>6],
["ten"=>"Hoang Thi K","ngaysinh"=>"2000-10-10","gioitinh"=>"Nu","toan"=>8,"van"=>9,"anh"=>9],
["ten"=>"Nguyen Van L","ngaysinh"=>"2000-11-11","gioitinh"=>"Nam","toan"=>7,"van"=>7,"anh"=>7],
["ten"=>"Tran Thi M","ngaysinh"=>"2000-12-12","gioitinh"=>"Nu","toan"=>8,"van"=>8,"anh"=>8],
["ten"=>"Le Van N","ngaysinh"=>"2000-01-13","gioitinh"=>"Nam","toan"=>6,"van"=>5,"anh"=>6],
["ten"=>"Pham Thi O","ngaysinh"=>"2000-02-14","gioitinh"=>"Nu","toan"=>9,"van"=>8,"anh"=>9],
["ten"=>"Hoang Van P","ngaysinh"=>"2000-03-15","gioitinh"=>"Nam","toan"=>7,"van"=>6,"anh"=>7],
["ten"=>"Nguyen Thi Q","ngaysinh"=>"2000-04-16","gioitinh"=>"Nu","toan"=>8,"van"=>9,"anh"=>8],
["ten"=>"Tran Van R","ngaysinh"=>"2000-05-17","gioitinh"=>"Nam","toan"=>6,"van"=>7,"anh"=>6],
["ten"=>"Le Thi S","ngaysinh"=>"2000-06-18","gioitinh"=>"Nu","toan"=>9,"van"=>9,"anh"=>9],
["ten"=>"Pham Van T","ngaysinh"=>"2000-07-19","gioitinh"=>"Nam","toan"=>7,"van"=>7,"anh"=>8],
["ten"=>"Hoang Thi U","ngaysinh"=>"2000-08-20","gioitinh"=>"Nu","toan"=>8,"van"=>8,"anh"=>9]
];


// 2. Tính điểm trung bình cho sinh viên
function tinhDiemTB(&$students){
    for($i=0;$i<count($students);$i++){
        $students[$i]["dtb"] =
        ($students[$i]["toan"] +
         $students[$i]["van"] +
         $students[$i]["anh"]) / 3;
    }
}


// 3. Sắp xếp sinh viên theo tên
function sapXepTheoTen(&$students){

    for($i=0;$i<count($students)-1;$i++){

        for($j=$i+1;$j<count($students);$j++){

            if($students[$i]["ten"] > $students[$j]["ten"]){

                $temp = $students[$i];
                $students[$i] = $students[$j];
                $students[$j] = $temp;

            }

        }

    }

}


// 4. In danh sách sinh viên
function inDanhSach($students){

    for($i=0;$i<count($students);$i++){

        echo $students[$i]["ten"]." - ";
        echo $students[$i]["gioitinh"]." - ";
        echo $students[$i]["dtb"]."<br>";

    }

}


// 5. Lấy danh sách sinh viên nữ
function danhSachNu($students){

    $result=[];

    for($i=0;$i<count($students);$i++){

        if($students[$i]["gioitinh"]=="Nu"){

            $result[]=$students[$i];

        }

    }

    return $result;

}


// 6. Danh sách sinh viên có điểm TB >= 8
function sinhVienGioi($students){

    $result=[];

    for($i=0;$i<count($students);$i++){

        if($students[$i]["dtb"]>=8){

            $result[]=$students[$i];

        }

    }

    return $result;

}


// 7. Tìm sinh viên nữ có điểm TB cao nhất
function nuDiemCaoNhat($students){

    $max=null;

    for($i=0;$i<count($students);$i++){

        if($students[$i]["gioitinh"]=="Nu"){

            if($max==null || $students[$i]["dtb"]>$max["dtb"]){

                $max=$students[$i];

            }

        }

    }

    return $max;

}



// =====================
// CHẠY CHƯƠNG TRÌNH
// =====================

// tính điểm TB
tinhDiemTB($students);

// sắp xếp theo tên
sapXepTheoTen($students);

// in danh sách sinh viên
echo "<h3>Danh sách sinh viên sau khi sắp xếp</h3>";
inDanhSach($students);


// danh sách nữ
echo "<h3>Danh sách sinh viên nữ</h3>";
$nu=danhSachNu($students);
print_r($nu);


// sinh viên giỏi
echo "<h3>Sinh viên có điểm TB >= 8</h3>";
print_r(sinhVienGioi($students));


// nữ điểm cao nhất
echo "<h3>Nữ có điểm TB cao nhất</h3>";
print_r(nuDiemCaoNhat($students));

?>