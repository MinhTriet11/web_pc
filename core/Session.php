<?php
class Session{
    /**
     * data(key, value)
     * data(key) => get session
     * 
     */
    static public function data($key='', $value = ''){
        $sessionKey = self::isInvalid();
        if (!empty($value)){
            if (!empty($key)){
                $_SESSION[$sessionKey][$key] = $value; //set
                return true;
            }
            return false;
        }else{
            if (empty($key)){
                if (isset($_SESSION[$sessionKey])){
                return $_SESSION[$sessionKey];
                }
            }else{
                if (isset($_SESSION[$sessionKey][$key])){
                    return $_SESSION[$sessionKey][$key]; //get
                }
            }
        }
    }

    /**
     * delete(key) => xoa session voi key
     * delete() => xoa het
     */

    static public function delete($key= ''){
        $sessionKey = self::isInvalid();
        if (!empty($key)){
            if (isset($_SESSION[$sessionKey][$key]));{
                unset($_SESSION[$sessionKey][$key]);
                return true;
            }
            return false;
        }else{
            unset($_SESSION[$sessionKey]);
            return true;
        }
        return false;
    }

    static public function showErrors($message){
        $data = ['message'=>$message];
        App::$app->loadError('exception', $data);
        die();
    }

    /**
     * flash data
     * -set => giong nhu set session
     * -get => giong nhu get session, xoa luon sau khi get
     */

    static public function flash($key = '', $value = ''){
        $dataFlash = self::data($key, $value);
        if (empty($value)){
            self::delete($key);
        }
        return $dataFlash;
    }

    static function isInvalid(){
        global $config;
        if (!empty($config['session'])){
            $sessionConfig = $config['session'];
            if (!empty($sessionConfig['session_key'])){
                $sessionKey = $sessionConfig['session_key'];
                return $sessionKey;
            }else{
                self::showErrors('Thiếu cấu hình session. Vui lòng kiểm tra lại!');
            }
        }else{
            self::showErrors('Thiếu cấu hình session. Vui lòng kiểm tra lại!');
        }
    }
}
?>