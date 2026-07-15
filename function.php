 <?php
include("fun.php");
    function pr($arr)
    {
        echo "<pre>";
        print_r($arr);
        echo "</pre>";
        die();
    }


    function getHotelImageData($hid = '', $accessValue = '', $accessKey = '', $imgName = '', $imgId = '', $array = '', $hotelSlug = '', $private = ''){
        global $conDB;
        $query = "select * from hotel_image where id != ''";
        if ($imgId != '') {
            $query .= " and id = '$imgId'";
        }
        if ($hid != '') {
            $query .= " and hotelId = '$hid'";
        }
        if ($accessValue != '') {
            $query .= " and accessValue = '$accessValue'";
        };
        if ($accessKey != '') {
            $query .= " and accessId = '$accessKey'";
        };
        if ($imgName != '') {
            $query .= " and image = '$imgName'";
        };
        if ($private != '') {
            $query .= " and private = '$private'";
        };
        $sql = mysqli_query($conDB, $query);
        $img = array();
        $slug = '';
        if (mysqli_num_rows($sql)) {
            while ($row = mysqli_fetch_assoc($sql)) {
                $hotelArray = hotelDetail();
                $slug = (isset($hotelArray['slug'])) ? $hotelArray['slug'] : '';

                $fullUrl = getImgPath($row['private'], $row['image'], '', '', $slug);
                $img[] = array_merge($row, ['fullUrl' => $fullUrl]);
            }
        }

        if ($array == '') {
            if (mysqli_num_rows($sql)) {
            } else {
                $img[] = ['image' => 'demo-img.png'];
            }
        }


        return $img;
    }

    function getImgPath($type, $name = '', $server = '', $parentPath = '', $hSlug = ''){
        global $HotelSlug;
        $HotelSlug = ($hSlug == '') ? $HotelSlug : $hSlug;
        $site = ($server != '') ? SERVER_ADMIN_IMG : FRONT_SITE_IMG;
        if ($parentPath != '') {
            $data = "img/$HotelSlug/$type/";
        } else {
            if ($name == 'demo-img.png') {
                $data = ($name == null || $name == '') ? '' : $site . $name;
            } else {
                $data = ($name == null || $name == '') ? '' : $site . $HotelSlug . '/' . $type . '/' . $name;
            }
        }
        return $data;
    }

    function hotelDetail()
    {
        global $conDB;
        $hid = HOTELID;
        $sql = mysqli_query($conDB, "select hotel.*, hotelprofile.*, hotelprofile.id as hotelprofileId, propertylocation.*, propertylocation.id as propertylocationId  from hotel, hotelprofile, propertylocation where hotel.hCode = $hid and hotelprofile.hotelId = $hid and propertylocation.hotelId = $hid");
        $row = mysqli_fetch_assoc($sql);
        $locationArry = [$row['address'], $row['city'], $row['state'], $row['pincode']];
        $location = implode(', ', array_filter($locationArry));
        $advance = [
            'full_address' => $location
        ];
        $data = array_merge($row, $advance);
        return $data;
    }

    function getSlider($sid = '')
    {
        global $conDB;
        $hid = HOTELID;

        $sidStatus = '';
        if ($sid != '') {
            $sidStatus = " and id = '$sid'";
        }

        $sql = mysqli_query($conDB, "select * from wb_slider where hotelId = '$hid' $sidStatus");
        $data = array();

        if (mysqli_num_rows($sql) > 0) {
            while ($row = mysqli_fetch_assoc($sql)) {
                $data[] = [

                    'id' => $row['id'],
                    'title' => $row['title'],
                    'subtitle' => $row['subTitle'],
                    'img' => $row['img'],
                    'status' => $row['status'],
                    'imgPath' => getHotelImageData($hid, '', '', '', $row['img'])[0]['fullUrl']
                ];
            }
        } else {
            $data = array();
        }
        return $data;
    }


    function getRoomArray($limit = ''){
        global $conDB;
        $hid = HOTELID;
        $sql = mysqli_query($conDB, "select room.*,roomratetype.id as rdid from room,roomratetype where room.hotelId='$hid' and room.id=roomratetype.room_id group by(room.id) ORDER BY `roomratetype`.`doublePrice` asc");
        $data = [];
        if (mysqli_num_rows($sql) > 0) {

            while ($room_rows = mysqli_fetch_assoc($sql)) {
                $nAdult = 2;
                // $price = getRoomPriceById($room_rows['id'], $room_rows['rdid'], $nAdult, date('Y-m-d'));
                $price = 0;
                $advance = [
                    'roomPrice' => number_format(floatval($price)),
                    'roomImgArray' => getImageById($room_rows['id']),
                ];
                $data[] = array_merge($room_rows, $advance);
            }
        };

        return $data;
    }

    function getRoomPriceById($rid, $rdid, $nadult, $date, $date2 = ''){
        global $conDB;
        $hotelId = HOTELID;
        $date = ($date == '') ? date('Y-m-d') : $date;
        $countAdult = (count(getRoomArr($hotelId, $rid)) > 0) ? getRoomArr($hotelId, $rid)[0]['noAdult'] : 2;
        $rdid = ($rdid == '') ? getRoomArr($hotelId, $rid)[0]['rdid'] : $rdid;

        if ($countAdult < $nadult) {
            $nadult = $countAdult;
        }

        if ($nadult > 2) {
            $nadult = 2;
        }

        $returnData = array();

        if (count(getInventory('', $rid, $rdid, $date)) > 0) {
            $inventoryArry = getInventory('', $rid, $rdid, $date);
            $singlePrice = $inventoryArry['price'];
            $doblePrice = $inventoryArry['price2'];
            $minPrice = min($singlePrice, $doblePrice);

            if ($nadult == 1) {
                $price = $singlePrice;
            } elseif ($nadult == 2) {
                $price = $doblePrice;
            }

            $returnData = [
                'price' => $price,
                'minPrice' => $minPrice
            ];
        }

        if (!isset($price) || $price == 0) {
            $sql = mysqli_query($conDB, "select * from roomratetype where id = '$rdid' and room_id = '$rid'");
            $roomArray = mysqli_fetch_assoc($sql);
            $roomSinglePrice = $roomArray['singlePrice'];
            $roomDoblePrice = $roomArray['doublePrice'];
            $minPrice = min($roomSinglePrice, $roomDoblePrice);

            if ($nadult == 1) {
                $price = $roomSinglePrice;
            } elseif ($nadult == 2) {
                $price = $roomDoblePrice;
            }

            $returnData = [
                'price' => $price,
                'minPrice' => $minPrice
            ];
        }

        return $returnData;
    }

    function getImageById($rid = '', $hotelSlug = ''){
        global $conDB;
        $query = "select * from room_img where id != ''";
        if ($rid != '') {
            $query .= " and room_id = '$rid'";
        }

        $sql = mysqli_query($conDB, $query);
        $data = array();
        if (mysqli_num_rows($sql) > 0) {
            if (mysqli_num_rows($sql)) {
                while ($row = mysqli_fetch_assoc($sql)) {
                    $imgId = $row['image'];
                    $setImgArry = array();
                    if (count(getHotelImageData(HOTELID, '', '', '', $imgId)) > 0) {
                        $imgArry = getHotelImageData(HOTELID, '', '', '', $imgId, '', $hotelSlug)[0];
                        $setImgArry = [
                            'fullUrl' => $imgArry['fullUrl'],
                            'altTag' => $imgArry['altTag'],
                            'title' => $imgArry['title']
                        ];
                    }

                    $data[] = array_merge($row, $setImgArry);
                }
            }
        }

        return $data;
    }

    function getBlogArray($limit = ''){
        global $conDB;
        $hotelId = HOTELID;
        $query = "select * from wb_blog where hotelId = '$hotelId' order by id DESC ";
        if($limit != ''){
            $query .= " limit $limit";
        }
        $sql = mysqli_query($conDB, $query);
        $data = [];
        if (mysqli_num_rows($sql) > 0) {
            while ($imgrow = mysqli_fetch_assoc($sql)) {
                $data[] = $imgrow;
            }
        };

        return $data;
    }

    function getGalleryArray($limit = ''){
        global $conDB;
        $hotelId = HOTELID;

        $query = "select * from wb_gallery where hotelId = '$hotelId' order by id DESC ";
        if($limit != ''){
            $query .= " limit $limit";
        }
        $sql = mysqli_query($conDB, $query);
        $data = [];
        if (mysqli_num_rows($sql) > 0) {
            while ($imgrow = mysqli_fetch_assoc($sql)) {
                $data[] = $imgrow;
            }
        };

        return $data;
    }

    ?>