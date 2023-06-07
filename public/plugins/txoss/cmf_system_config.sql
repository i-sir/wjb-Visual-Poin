/*
Navicat MySQL Data Transfer

Source Server         : 本地
Source Server Version : 50726
Source Host           : localhost:3306
Source Database       : weiadmin-oss

Target Server Type    : MYSQL
Target Server Version : 50726
File Encoding         : 65001

Date: 2022-04-18 10:35:41
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for cmf_system_config
-- ----------------------------
DROP TABLE IF EXISTS `cmf_system_config`;
CREATE TABLE `cmf_system_config` (
  `type` varchar(20) DEFAULT '' COMMENT '分类',
  `name` varchar(100) DEFAULT '' COMMENT '配置名',
  `value` varchar(500) DEFAULT '' COMMENT '配置值',
  `remark` varchar(255) DEFAULT NULL,
  KEY `idx_system_config_type` (`type`),
  KEY `idx_system_config_name` (`name`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='系统-配置';

-- ----------------------------
-- Records of cmf_system_config
-- ----------------------------
INSERT INTO `cmf_system_config` VALUES ('storage', 'allow_exts', 'jpg,jpeg,png,gif,bmp4', '图片类型');
INSERT INTO `cmf_system_config` VALUES ('storage', 'txcos_point', '1', null);
INSERT INTO `cmf_system_config` VALUES ('storage', 'txcos_bucket', '2', null);
INSERT INTO `cmf_system_config` VALUES ('storage', 'txcos_access_key', '3', null);
INSERT INTO `cmf_system_config` VALUES ('storage', 'txcos_secret_key', '4', null);
INSERT INTO `cmf_system_config` VALUES ('storage', 'txcos_http_protocol', 'https', 'type/http/https');
INSERT INTO `cmf_system_config` VALUES ('storage', 'txcos_http_domain', '6666', 'domain');
