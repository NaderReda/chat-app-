
<?php

while($row = mysqli_fetch_assoc($sql)){

    // آخر رسالة بين المستخدم الحالي والمستخدم الآخر
    $sql2 = "SELECT * FROM messages WHERE 
                (incoming_msg_id = {$row['unique_id']} OR outgoing_msg_id = {$row['unique_id']})
                AND (outgoing_msg_id = {$outgoing_id} OR incoming_msg_id = {$outgoing_id})
                ORDER BY msg_id DESC LIMIT 1";

    $query2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($query2);

    $result = (mysqli_num_rows($query2) > 0) ? $row2['msg'] : "No message available";

    // تقصير النص لو طويل
    $msg = (strlen($result) > 28) ? substr($result, 0, 28) . '...' : $result;
    $you = (isset($row2['outgoing_msg_id']) && $outgoing_id == $row2['outgoing_msg_id']) ? "you: " : "";

    // حساب حالة الأونلاين بدقة بناءً على last_seen
    $offline = "";
    if(isset($row['last_seen'])){
        $last_seen = strtotime($row['last_seen']);
        $current_time = time();
        if(($current_time - $last_seen) > 300){ // 5 دقائق
            $offline = "offline";
        }
    }

    // إخفاء المستخدم الحالي
    $hide_me = ($outgoing_id == $row['unique_id']) ? "hide" : "";

    // إخراج النتيجة
  $output .= '
  <a href="chat.php?user_id='. $row['unique_id'] .'">
    <div class="content">
      <img src="php/images/'. $row['img'] .'" alt="">
      <div class="details">
        <span>'. $row['fname'] ." ". $row['lname'] .'</span>
        <p>'. $row['status'] .'</p>
      </div>
    </div>
    <div class="status-dot '. ($row['status'] == "offline now" ? "offline" : "online") .'">
      <i class="fas fa-circle"></i>
    </div>
   </a>';

}
?>

