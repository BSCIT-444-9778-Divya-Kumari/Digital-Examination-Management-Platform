-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2015 at 06:33 AM
-- Server version: 5.6.19
-- PHP Version: 5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `email` varchar(50) NOT NULL,
  `password` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`email`, `password`) VALUES
('divyacimage06@gmail.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `answer`
--

CREATE TABLE IF NOT EXISTS `answer` (
  `qid` text NOT NULL,
  `ansid` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `answer`
--

INSERT INTO `answer` (`qid`, `ansid`) VALUES
('c001', 'c001a'),
('c002', 'c002a'),
('c003', 'c003a'),
('c004', 'c004b'),
('c005', 'c005b'),
('c006', 'c006b'),
('c007', 'c007c'),
('c008', 'c008a'),
('c009', 'c009a'),
('c010', 'c010a'),
('j001', 'j001c'),
('j002', 'j002a'),
('j003', 'j003a'),
('j004', 'j004a'),
('j005', 'j005b'),
('j006', 'j006c'),
('j007', 'j007a'),
('j008', 'j008a'),
('j009', 'j009a'),
('j010', 'j010a'),
('p001', 'p001a'),
('p002', 'p002a'),
('p003', 'p003a'),
('p004', 'p004a'),
('p005', 'p005a'),
('p006', 'p006a'),
('p007', 'p007a'),
('p008', 'p008a'),
('p009', 'p009a'),
('p010', 'p010a'),
('d001', 'd001a'),
('d002', 'd002a'),
('d003', 'd003a'),
('d004', 'd004a'),
('d005', 'd005a'),
('d006', 'd006a'),
('d007', 'd007a'),
('d008', 'd008a'),
('d009', 'd009a'),
('d010', 'd010a'),
('db001', 'db001a'),
('db002', 'db002a'),
('db003', 'db003a'),
('db004', 'db004a'),
('db005', 'db005a'),
('db006', 'db006a'),
('db007', 'db007a'),
('db008', 'db008a'),
('db009', 'db009a'),
('db010', 'db010a'),
('n001', 'n001a'),
('n002', 'n002a'),
('n003', 'n003a'),
('n004', 'n004a'),
('n005', 'n005a'),
('n006', 'n006a'),
('n007', 'n007a'),
('n008', 'n008a'),
('n009', 'n009a'),
('n010', 'n010a');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE IF NOT EXISTS `feedback` (
  `id` text NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `feedback` varchar(500) NOT NULL,
  `date` date NOT NULL,
  `time` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `subject`, `feedback`, `date`, `time`) VALUES
('55846be776610', 'testing', 'divyacimage06@gmail.com', 'testing', 'testing stART', '2015-06-19', '09:22:15pm'),
('5584ddd0da0ab', 'netcamp', 'divyacimage06@gmail.com', 'feedback', ';mLBLB', '2015-06-20', '05:28:16am'),
('558510a8a1234', 'Divya Kumari', 'divyacimage06@gmail.com', 'dl;dsnklfn', 'fmdsfld fdj', '2015-06-20', '09:05:12am'),
('5585509097ae2', 'Divya', 'divyacimage06@gmail.com', 'kcsncsk', 'l.mdsavn', '2015-06-20', '01:37:52pm'),
('5586ee27af2c9', 'vikas', 'vikas@gmail.com', 'trial feedback', 'triaal feedbak', '2015-06-21', '07:02:31pm'),
('5589858b6c43b', 'nik', 'nik1@gmail.com', 'good', 'good site', '2015-06-23', '06:12:59pm');

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE IF NOT EXISTS `history` (
  `email` varchar(50) NOT NULL,
  `eid` text NOT NULL,
  `score` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `correct` int(11) NOT NULL,
  `wrong` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`email`, `eid`, `score`, `level`, `correct`, `wrong`, `date`) VALUES
('divyacimage06@gmail.com', '558921841f1ec', 4, 2, 2, 0, '2015-06-23 09:31:26'),
('divyacimage06@gmail.com', '558920ff906b8', 4, 2, 2, 0, '2015-06-23 13:32:09'),
('avantika420@gmail.com', '558921841f1ec', 4, 2, 2, 0, '2015-06-23 14:33:04'),
('avantika420@gmail.com', '5589222f16b93', 4, 2, 2, 0, '2015-06-23 14:49:39'),
('divyacimage06@gmail.com', '5589741f9ed52', 4, 5, 3, 2, '2015-06-23 15:07:16'),
('mi5@hollywood.com', '5589222f16b93', 4, 2, 2, 0, '2015-06-23 15:12:56'),
('nik1@gmail.com', '558921841f1ec', 1, 2, 1, 1, '2015-06-23 16:11:50'),
('divyacimage06@gmail.com', '5589222f16b93', 1, 2, 1, 1, '2015-06-24 03:22:38');

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE IF NOT EXISTS `options` (
  `qid` varchar(50) NOT NULL,
  `option` varchar(5000) NOT NULL,
  `optionid` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`qid`, `option`, `optionid`) VALUES
('c001', 'int', 'c001a'),
('c001', 'void', 'c001b'),
('c001', 'float', 'c001c'),
('c001', 'char', 'c001d'),
('c002', '// and /* */', 'c002a'),
('c002', '#', 'c002b'),
('c002', '<!-- -->', 'c002c'),
('c002', '**', 'c002d'),
('c003', 'printf()', 'c003a'),
('c003', 'scan()', 'c003b'),
('c003', 'print()', 'c003c'),
('c003', 'cout', 'c003d'),
('c004', 'int', 'c004a'),
('c004', 'float', 'c004b'),
('c004', 'char', 'c004c'),
('c004', 'double', 'c004d'),
('c005', '2 bytes', 'c005a'),
('c005', '4 bytes', 'c005b'),
('c005', '8 bytes', 'c005c'),
('c005', '1 byte', 'c005d'),
('c006', '*', 'c006a'),
('c006', '&', 'c006b'),
('c006', '%', 'c006c'),
('c006', '#', 'c006d'),
('c007', 'for', 'c007a'),
('c007', 'while', 'c007b'),
('c007', 'do-while', 'c007c'),
('c007', 'none', 'c007d'),
('c008', 'Variable storing address', 'c008a'),
('c008', 'Variable storing value', 'c008b'),
('c008', 'Function', 'c008c'),
('c008', 'Array', 'c008d'),
('c009', 'stdio.h', 'c009a'),
('c009', 'conio.h', 'c009b'),
('c009', 'math.h', 'c009c'),
('c009', 'string.h', 'c009d'),
('c010', 'const', 'c010a'),
('c010', 'static', 'c010b'),
('c010', 'final', 'c010c'),
('c010', 'define', 'c010d'),
('j001', 'Compiled language', 'j001a'),
('j001', 'Interpreted', 'j001b'),
('j001', 'Both', 'j001c'),
('j001', 'None', 'j001d'),
('j002', 'Java Virtual Machine', 'j002a'),
('j002', 'Java Variable Method', 'j002b'),
('j002', 'Joint Virtual Machine', 'j002c'),
('j002', 'None', 'j002d'),
('j003', 'extends', 'j003a'),
('j003', 'implements', 'j003b'),
('j003', 'inherit', 'j003c'),
('j003', 'super', 'j003d'),
('j004', 'public static void main(String[] args)', 'j004a'),
('j004', 'public void main(String[] args)', 'j004b'),
('j004', 'static void main(String[] args)', 'j004c'),
('j004', 'void main(String[] args)', 'j004d'),
('j005', 'Platform dependent', 'j005a'),
('j005', 'Platform independent', 'j005b'),
('j005', 'Both', 'j005c'),
('j005', 'None', 'j005d'),
('j006', 'int', 'j006a'),
('j006', 'float', 'j006b'),
('j006', 'String', 'j006c'),
('j006', 'char', 'j006d'),
('j007', 'new', 'j007a'),
('j007', 'create', 'j007b'),
('j007', 'object', 'j007c'),
('j007', 'instance', 'j007d'),
('j008', 'Overloading', 'j008a'),
('j008', 'Overriding', 'j008b'),
('j008', 'Inheritance', 'j008c'),
('j008', 'Polymorphism', 'j008d'),
('j009', 'default', 'j009a'),
('j009', 'public', 'j009b'),
('j009', 'private', 'j009c'),
('j009', 'protected', 'j009d'),
('j010', 'java.lang', 'j010a'),
('j010', 'java.util', 'j010b'),
('j010', 'java.io', 'j010c'),
('j010', 'java.awt', 'j010d'),
('p001', 'Interpreted', 'p001a'),
('p001', 'Compiled', 'p001b'),
('p001', 'Both', 'p001c'),
('p001', 'None', 'p001d'),
('p002', '#', 'p002a'),
('p002', '//', 'p002b'),
('p002', '/* */', 'p002c'),
('p002', '--', 'p002d'),
('p003', 'Mutable', 'p003a'),
('p003', 'Immutable', 'p003b'),
('p003', 'Static', 'p003c'),
('p003', 'Dynamic', 'p003d'),
('p004', 'Immutable', 'p004a'),
('p004', 'Mutable', 'p004b'),
('p004', 'Static', 'p004c'),
('p004', 'Dynamic', 'p004d'),
('p005', 'def', 'p005a'),
('p005', 'function', 'p005b'),
('p005', 'func', 'p005c'),
('p005', 'define', 'p005d'),
('p006', 'Dictionary', 'p006a'),
('p006', 'List', 'p006b'),
('p006', 'Tuple', 'p006c'),
('p006', 'Set', 'p006d'),
('p007', 'print()', 'p007a'),
('p007', 'echo()', 'p007b'),
('p007', 'printf()', 'p007c'),
('p007', 'write()', 'p007d'),
('p008', 'input()', 'p008a'),
('p008', 'read()', 'p008b'),
('p008', 'scan()', 'p008c'),
('p008', 'get()', 'p008d'),
('p009', '.py', 'p009a'),
('p009', '.python', 'p009b'),
('p009', '.pyc', 'p009c'),
('p009', '.p', 'p009d'),
('p010', 'OOP + functional + procedural', 'p010a'),
('p010', 'Only OOP', 'p010b'),
('p010', 'Only functional', 'p010c'),
('p010', 'Only procedural', 'p010d'),
('d001', 'LIFO', 'd001a'),
('d001', 'FIFO', 'd001b'),
('d001', 'LILO', 'd001c'),
('d001', 'FILO', 'd001d'),
('d002', 'FIFO', 'd002a'),
('d002', 'LIFO', 'd002b'),
('d002', 'LILO', 'd002c'),
('d002', 'FILO', 'd002d'),
('d003', 'pointers', 'd003a'),
('d003', 'arrays', 'd003b'),
('d003', 'variables', 'd003c'),
('d003', 'functions', 'd003d'),
('d004', '2', 'd004a'),
('d004', '1', 'd004b'),
('d004', '3', 'd004c'),
('d004', '4', 'd004d'),
('d005', 'push, pop', 'd005a'),
('d005', 'enqueue, dequeue', 'd005b'),
('d005', 'add, remove', 'd005c'),
('d005', 'insert, delete', 'd005d'),
('d006', 'enqueue, dequeue', 'd006a'),
('d006', 'push, pop', 'd006b'),
('d006', 'add, remove', 'd006c'),
('d006', 'insert, delete', 'd006d'),
('d007', '0', 'd007a'),
('d007', '1', 'd007b'),
('d007', ' -1', 'd007c'),
('d007', 'any', 'd007d'),
('d008', 'vertices and edges', 'd008a'),
('d008', 'nodes and links', 'd008b'),
('d008', 'points and lines', 'd008c'),
('d008', 'elements and connections', 'd008d'),
('d009', 'complete binary tree', 'd009a'),
('d009', 'binary search tree', 'd009b'),
('d009', 'AVL tree', 'd009c'),
('d009', 'red-black tree', 'd009d'),
('d010', 'Binary search (sorted data)', 'd010a'),
('d010', 'Linear search', 'd010b'),
('d010', 'Hash search', 'd010c'),
('d010', 'Interpolation search', 'd010d'),
('db001', 'Database Management System', 'db001a'),
('db001', 'Data Base Management System', 'db001b'),
('db001', 'Database Managing System', 'db001c'),
('db001', 'Data Management System', 'db001d'),
('db002', 'managing database', 'db002a'),
('db002', 'creating websites', 'db002b'),
('db002', 'programming', 'db002c'),
('db002', 'designing', 'db002d'),
('db003', 'uniquely identifies record', 'db003a'),
('db003', 'links tables', 'db003b'),
('db003', 'stores data', 'db003c'),
('db003', 'indexes table', 'db003d'),
('db004', 'links tables', 'db004a'),
('db004', 'uniquely identifies record', 'db004b'),
('db004', 'stores data', 'db004c'),
('db004', 'indexes table', 'db004d'),
('db005', 'reduces redundancy', 'db005a'),
('db005', 'increases redundancy', 'db005b'),
('db005', 'normalizes data', 'db005c'),
('db005', 'denormalizes data', 'db005d'),
('db006', 'SELECT', 'db006a'),
('db006', 'INSERT', 'db006b'),
('db006', 'UPDATE', 'db006c'),
('db006', 'DELETE', 'db006d'),
('db007', 'INSERT', 'db007a'),
('db007', 'SELECT', 'db007b'),
('db007', 'UPDATE', 'db007c'),
('db007', 'DELETE', 'db007d'),
('db008', 'DELETE', 'db008a'),
('db008', 'SELECT', 'db008b'),
('db008', 'INSERT', 'db008c'),
('db008', 'UPDATE', 'db008d'),
('db009', 'UPDATE', 'db009a'),
('db009', 'SELECT', 'db009b'),
('db009', 'INSERT', 'db009c'),
('db009', 'DELETE', 'db009d'),
('db010', 'rows and columns', 'db010a'),
('db010', 'fields and records', 'db010b'),
('db010', 'data and information', 'db010c'),
('db010', 'tables and databases', 'db010d'),
('n001', 'Internet Protocol', 'n001a'),
('n001', 'Internal Protocol', 'n001b'),
('n001', 'Internet Package', 'n001c'),
('n001', 'Internal Package', 'n001d'),
('n002', '7', 'n002a'),
('n002', '5', 'n002b'),
('n002', '4', 'n002c'),
('n002', '6', 'n002d'),
('n003', 'connection-oriented', 'n003a'),
('n003', 'connectionless', 'n003b'),
('n003', 'packet-switched', 'n003c'),
('n003', 'circuit-switched', 'n003d'),
('n004', 'connectionless', 'n004a'),
('n004', 'connection-oriented', 'n004b'),
('n004', 'reliable', 'n004c'),
('n004', 'unreliable', 'n004d'),
('n005', 'HyperText Transfer Protocol', 'n005a'),
('n005', 'HyperText Transmission Protocol', 'n005b'),
('n005', 'High Transfer Protocol', 'n005c'),
('n005', 'Hyper Transfer Protocol', 'n005d'),
('n006', 'IPv4, IPv6', 'n006a'),
('n006', 'IPv4 only', 'n006b'),
('n006', 'IPv6 only', 'n006c'),
('n006', 'IPv3, IPv5', 'n006d'),
('n007', 'Network layer', 'n007a'),
('n007', 'Data link layer', 'n007b'),
('n007', 'Physical layer', 'n007c'),
('n007', 'Transport layer', 'n007d'),
('n008', 'physical address', 'n008a'),
('n008', 'logical address', 'n008b'),
('n008', 'IP address', 'n008c'),
('n008', 'port address', 'n008d'),
('n009', 'domain to IP', 'n009a'),
('n009', 'IP to domain', 'n009b'),
('n009', 'domain to MAC', 'n009c'),
('n009', 'MAC to domain', 'n009d'),
('n010', 'Local Area Network', 'n010a'),
('n010', 'Wide Area Network', 'n010b'),
('n010', 'Metropolitan Area Network', 'n010c'),
('n010', 'Personal Area Network', 'n010d');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE IF NOT EXISTS `questions` (
  `eid` text NOT NULL,
  `qid` text NOT NULL,
  `qns` text NOT NULL,
  `choice` int(10) NOT NULL,
  `sn` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`eid`, `qid`, `qns`, `choice`, `sn`) VALUES
('c001', 'c001', 'What is the default return type of a function in C?', 4, 1),
('c001', 'c002', 'Which symbol is used for comments in C?', 4, 2),
('c001', 'c003', 'Which function is used to print output?', 4, 3),
('c001', 'c004', 'Which data type is used for decimal values?', 4, 4),
('c001', 'c005', 'What is the size of int (generally)?', 4, 5),
('c001', 'c006', 'Which operator is used for address?', 4, 6),
('c001', 'c007', 'Which loop runs at least once?', 4, 7),
('c001', 'c008', 'What is a pointer?', 4, 8),
('c001', 'c009', 'Which header file is used for printf()?', 4, 9),
('c001', 'c010', 'Which keyword is used to define constant?', 4, 10),
('java001', 'j001', 'Java is a:', 4, 1),
('java001', 'j002', 'JVM stands for:', 4, 2),
('java001', 'j003', 'Which keyword is used for inheritance?', 4, 3),
('java001', 'j004', 'Main method signature?', 4, 4),
('java001', 'j005', 'Java is:', 4, 5),
('java001', 'j006', 'Which is not primitive type?', 4, 6),
('java001', 'j007', 'Which keyword is used to create object?', 4, 7),
('java001', 'j008', 'Which concept allows multiple methods same name?', 4, 8),
('java001', 'j009', 'Which access modifier is default?', 4, 9),
('java001', 'j010', 'Which package is automatically imported?', 4, 10),
('python001', 'p001', 'Python is:', 4, 1),
('python001', 'p002', 'Which symbol is used for comments?', 4, 2),
('python001', 'p003', 'List is:', 4, 3),
('python001', 'p004', 'Tuple is:', 4, 4),
('python001', 'p005', 'Function keyword:', 4, 5),
('python001', 'p006', 'Which datatype stores key-value?', 4, 6),
('python001', 'p007', 'Output function:', 4, 7),
('python001', 'p008', 'Input function:', 4, 8),
('python001', 'p009', 'Which is correct extension?', 4, 9),
('python001', 'p010', 'Python supports:', 4, 10),
('ds001', 'd001', 'Stack follows:', 4, 1),
('ds001', 'd002', 'Queue follows:', 4, 2),
('ds001', 'd003', 'Linked list uses:', 4, 3),
('ds001', 'd004', 'Binary tree max children:', 4, 4),
('ds001', 'd005', 'Stack operations:', 4, 5),
('ds001', 'd006', 'Queue operations:', 4, 6),
('ds001', 'd007', 'Array index starts from:', 4, 7),
('ds001', 'd008', 'Graph consists of:', 4, 8),
('ds001', 'd009', 'Heap is:', 4, 9),
('ds001', 'd010', 'Searching fastest:', 4, 10),
('dbms001', 'db001', 'DBMS stands for:', 4, 1),
('dbms001', 'db002', 'SQL is used for:', 4, 2),
('dbms001', 'db003', 'Primary key:', 4, 3),
('dbms001', 'db004', 'Foreign key:', 4, 4),
('dbms001', 'db005', 'Normalization:', 4, 5),
('dbms001', 'db006', 'SQL command to fetch:', 4, 6),
('dbms001', 'db007', 'Insert data:', 4, 7),
('dbms001', 'db008', 'Delete data:', 4, 8),
('dbms001', 'db009', 'Update data:', 4, 9),
('dbms001', 'db010', 'Table consists of:', 4, 10),
('net001', 'n001', 'Full form of IP:', 4, 1),
('net001', 'n002', 'OSI layers:', 4, 2),
('net001', 'n003', 'TCP is:', 4, 3),
('net001', 'n004', 'UDP is:', 4, 4),
('net001', 'n005', 'HTTP stands for:', 4, 5),
('net001', 'n006', 'IP address version:', 4, 6),
('net001', 'n007', 'Router works at:', 4, 7),
('net001', 'n008', 'MAC address is:', 4, 8),
('net001', 'n009', 'DNS converts:', 4, 9),
('net001', 'n010', 'LAN stands for:', 4, 10);

-- --------------------------------------------------------

--
-- Table structure for table `quiz`
--

CREATE TABLE IF NOT EXISTS `quiz` (
  `eid` text NOT NULL,
  `title` varchar(100) NOT NULL,
  `correct` int(11) NOT NULL,
  `wrong` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `time` bigint(20) NOT NULL,
  `intro` text NOT NULL,
  `tag` varchar(100) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `quiz`
--

INSERT INTO `quiz` (`eid`, `title`, `correct`, `wrong`, `total`, `time`, `intro`, `tag`, `date`) VALUES
('c001', 'C Programming', 2, 1, 10, 10, 'Test your knowledge of C programming basics', 'c', '2026-03-22 12:00:00'),
('java001', 'Java Programming', 2, 1, 10, 10, 'Test your knowledge of Java programming basics', 'java', '2026-03-22 12:00:00'),
('python001', 'Python Programming', 2, 1, 10, 10, 'Test your knowledge of Python programming basics', 'python', '2026-03-22 12:00:00'),
('ds001', 'Data Structures', 2, 1, 10, 10, 'Test your knowledge of data structures', 'datastructures', '2026-03-22 12:00:00'),
('dbms001', 'Database Management Systems', 2, 1, 10, 10, 'Test your knowledge of DBMS concepts', 'dbms', '2026-03-22 12:00:00'),
('net001', 'Computer Networking', 2, 1, 10, 10, 'Test your knowledge of computer networking', 'networking', '2026-03-22 12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `rank`
--

CREATE TABLE IF NOT EXISTS `rank` (
  `email` varchar(50) NOT NULL,
  `score` int(11) NOT NULL,
  `time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `rank`
--

INSERT INTO `rank` (`email`, `score`, `time`) VALUES
('divyacimage06@gmail.com', 9, '2015-06-24 03:22:38'),
('avantika420@gmail.com', 8, '2015-06-23 14:49:39'),
('mi5@hollywood.com', 4, '2015-06-23 15:12:56'),
('nik1@gmail.com', 1, '2015-06-23 16:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE IF NOT EXISTS `user` (
  `name` varchar(50) NOT NULL,
  `gender` varchar(5) NOT NULL,
  `college` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `mob` bigint(20) NOT NULL,
  `password` varchar(50) NOT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`name`, `gender`, `college`, `email`, `mob`, `password`) VALUES
('Avantika', 'F', 'KNIT sultanpur', 'avantikaxyz@gmail.com', 123456789, 'e10adc3949ba59abbe56e057f20f883e'),
('Mark Zukarburg', 'M', 'Stanford', 'ceo@facebook.com', 987654321, 'e10adc3949ba59abbe56e057f20f883e'),
('Tom Cruze', 'M', 'Hollywood', 'mi5@hollywood.com', 7785068889, 'e10adc3949ba59abbe56e057f20f883e'),
('Netcamp', 'M', 'KNIT sultanpur', 'netcamp@gmail.com', 987654321, 'e10adc3949ba59abbe56e057f20f883e'),
('Divya Kumari', 'F', 'Cimage College,Patna', 'divyacimage06@gmail.com', 123456789, 'e10adc3949ba59abbe56e057f20f883e'),
('Vikash', 'M', 'KNIT sultanpur@gmail.com', 'vikash@gmail.com', 123456789, 'e10adc3949ba59abbe56e057f20f883e');


CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(50) NOT NULL,
  token VARCHAR(100) NOT NULL,
  expires_at DATETIME NOT NULL,
  INDEX(token)
);
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
