-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2026 at 05:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `internship`
--

-- --------------------------------------------------------

--
-- Table structure for table `evaluation`
--

CREATE TABLE `evaluation` (
  `evaluation_id` int(50) NOT NULL,
  `studentname` int(11) NOT NULL,
  `reg` int(11) NOT NULL,
  `course` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fieldsupervisor`
--

CREATE TABLE `fieldsupervisor` (
  `id` int(20) NOT NULL,
  `f_supervisor_id` varchar(30) NOT NULL,
  `fname` varchar(30) NOT NULL,
  `lname` varchar(30) NOT NULL,
  `organisation` varchar(30) NOT NULL,
  `tel` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `status` varchar(30) DEFAULT NULL,
  `placement_id` varchar(30) DEFAULT NULL,
  `pic` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `internplacement`
--

CREATE TABLE `internplacement` (
  `placement_id` varchar(30) NOT NULL,
  `organisationname` varchar(50) NOT NULL,
  `tel` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `location` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `internshipmarks`
--

CREATE TABLE `internshipmarks` (
  `ID` int(11) NOT NULL,
  `Regno` int(20) NOT NULL,
  `Name` varchar(20) NOT NULL,
  `Assessment` int(10) NOT NULL,
  `Report` int(20) NOT NULL,
  `Total` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logbook`
--

CREATE TABLE `logbook` (
  `id` int(5) NOT NULL,
  `dateofactivity` varchar(30) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `activities` varchar(5000) NOT NULL,
  `weeknumber` varchar(20) NOT NULL,
  `dateofentry` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `logbook`
--

INSERT INTO `logbook` (`id`, `dateofactivity`, `student_id`, `activities`, `weeknumber`, `dateofentry`) VALUES
(1, 'Day 2', '2018-b20-20009', 'Research topic: Modeling of infectious plant diseases', 'Week 1', '2021-04-17 23:01:29'),
(2, 'Day 1', '2018-B071-10042', '                                        COMPUTER GRAPHICS\r\nbusiness card in photoshop         \r\nwe installed adobe photoshop cc\r\nopened a new workspace gave it dymations 7x5        ', 'Week 1', '2021-04-20 13:15:34'),
(3, 'Day 3', '2018-B071-10042', '                                                        GRAPHICS\r\nchirstmas card              \r\n\r\nopened a new work space and used shapes and placed some images using the place tool\r\nand created rules                         ', 'Week 1', '2021-04-20 13:28:45'),
(4, 'Day 1', '2018-B071-10038', '              COMPUTER GRAPHICS - BUSINESS CARD\r\n\r\nOn this day I designed a Business card in Adobe photoshop.\r\nI used tools like; A move tool which moves a selection or layer. \r\n                          Type tool for texts. \r\n                           Shapes \r\nI added images and icons by clicking the file button, place embedded and then chose a folder which had the image or icon.\r\nI also added colors.                      ', 'Week 1', '2021-04-21 14:48:30'),
(5, 'Day 1', '2018-B071-10009', '                                          COMPUTER GRAPHICS(Business Card)\r\n\r\n     We started by downloading Photoshop on our laptops, after we designed the  business card and these were the steps; \r\n          \r\n\r\n       Step 1: Create A New Document. Open Photoshop and go to menu up top\r\n       Step 2: Setup Your Margins. Now that you have your blank untitled document open on the screen, head up to the top menu again\r\n       Step 3: Design Your Business Card. Design up your awesome card\r\n       Step 4: Save Your Business Card\r\n        Step 5: Send To Print  \r\n\r\n\r\n\r\n              ', 'Week 1', '2021-04-21 14:49:55'),
(6, 'Day 1', '2018-B071-10013', '                                                                                                             OKWIR RONALD 2018-B071-10013                                                                    \r\n\r\n                                       COMPUTER GRAPHIC (BUSINESS CARD) \r\n   \r\nINTERNSHIP AT WANRAN ACADEMY\r\nWEEK 1\r\nDAY ONE \r\nActivity\r\nIntroduction to Adobe Photoshop \r\nBUSINESS CARDS\r\n1.	Designing a business cards \r\nUsing Adobe Photoshop \r\n\r\n-Open Adobe Photoshop\r\n-Go to File\r\n-New\r\n-Name (Business card)\r\n-Preset (Custom)\r\n-Width: 8.5cm\r\n-Height: 4.5cm\r\n-Resolution: 300pixels/cm\r\n-Color Mode: RGB color 8bit\r\n-Background contents: White\r\n-OK\r\na)	Placing images in the background\r\nb)	Using move tool\r\nc)	Using text tool\r\nd)	Inserting text \r\ne)	Changing colors\r\nf)	Changing image opacity \r\ng)	Inserting shapes and arranging or moving them to back\r\nh)	Balancing content (graphics, texts, and space on the design).\r\n \r\n \r\n\r\n \r\n \r\n                                                    ', 'Week 1', '2021-04-21 15:04:03'),
(7, 'Day 3', '2018-B071-10013', '                                                                                    COMPUTER GRAPHIC (CHRISTMASS CARD)\r\nWEEK ONE\r\nDay 3\r\nActivity\r\nDesigning a Christmas card\r\nUsing Adobe Photoshop \r\n-Open Adobe Photoshop\r\n-Go to File\r\n-New\r\n-Name (Christmas card)\r\n-Preset (International Paper)\r\n-Size A4\r\n-Width: 29.7cm\r\n-Height: 21cm\r\n-Resolution: 300pixels/cm\r\n-Color Mode: RGB color 8bit\r\n-Background contents: White\r\n-OK\r\n-We used rectangle shape for designing a Christmas card\r\n-We used text for writing contents\r\n-We used Christmas images\r\n\r\nNB: when designing a card, donâ€™t overlap the content, text and images with background.\r\nAlways try to use normal colors and normal font face, than using a lot of font styles.\r\nAnd always use normal font size where necessary\r\n-Christmas card size (paper size)\r\n-Normal A4, on the landscape\r\n-29.7x21.cm for landscape\r\n-For portrait 21cmx29.7cm\r\n\r\n                                                ', 'Week 1', '2021-04-21 15:12:58'),
(8, 'Day 3', '2018-B071-10009', '              COMPUTER GRAPHICS(CHRISTMAS CARD)\r\nWe designed the Christmas card as follows;\r\n\r\n  1 .  Open Photoshop and create a New Document  and set a color mode with the â€˜Background Contentsâ€™ set to â€˜Whiteâ€™.\r\n  2.   Set â€˜Resolutionâ€™ of â€˜300â€™ and then  enter a name for our document.\r\n  3.  Click â€˜Createâ€™ from the bottom right corner to make a document   \r\n  4.  Go to layer palatte ,double click on the the layer and unlock it, rename it background\r\n  5.   Fill in the background color from the color picker dialogue box\r\n  6. Group both the background color \"white\" and foreground color as group 1\r\n  7.Get a frame or image  from the folder and copy it into the document and group it as 2 ,it should be above background color\r\n  8. Add in texts in good fronts to bring out good design\r\n  10. Then save  \r\n', 'Week 1', '2021-04-21 15:12:59'),
(9, 'Day 3', '2018-B071-10038', 'COMPUTER GRAPHICS - CHRISTMAS CARD   \r\n \r\nOn this day I designed a Christmas card in Adobe photoshop.\r\nI used tools like; A move tool which moves a selection or layer. \r\n                          Type tool for texts. \r\n                           Shapes \r\nI added images by clicking the file button, place embedded and then chose a folder which had the image.\r\nI also added colors.                                   ', 'Week 1', '2021-04-21 15:14:55'),
(10, 'Day 5', '2018-B071-10009', '              COMPUTER  GRAPHICS (COMBINING TWO IMAGES)  \r\n\r\nThese were the steps for combining two images;  \r\n   1. click on file, then open in photoshop choose any image, and place it to the document ad background\r\n   2.  click on file again, click on place then choose another image and also place it to the document make sure its above the first image\r\n   3. click on the opacity to make sure that the background image is less fill than the other so that the second image is also seen as the first one or click on fx then color overlay \r\n    4.then save  the document\r\n    ', 'Week 1', '2021-04-21 15:15:46'),
(11, 'Day 5', '2018-B071-10038', '              COMPUTER GRAPHICS - COMBINING TWO IMAGES\r\n\r\nOn this day I combined two different images in Adobe photo shop.\r\nI got two different images first.\r\nI opened the first image in Adobe photoshop.\r\nI placed the second image by going to Files button, place embedded button, got an image from the folder and clicked Place button.\r\nI then had to click the Image on the top and add the vector mask and gave it the gradient.               ', 'Week 1', '2021-04-21 15:16:09'),
(12, 'Day 5', '2018-B071-10013', '                                                                      COMPUTER GRAPHIC (COMBINING TWO IMAGES) \r\nWEEK ONE\r\nDay 5\r\nActivity\r\nCombining Two Images\r\nUsing Adobe Photoshop \r\nNB: When combing there must be some similarity in images\r\nNB: The first one you open the second one you place. Magic is done on the first one.\r\n-Open Adobe Photoshop\r\n-Open the first image\r\n-Then place another image (second image: should be just placed instead of opening)\r\n-From the placed image \r\n-Click add layer mask (just a click on symbol below the layers, on a small bar)\r\n-Click latter â€œGâ€ (Gradient tool) or click on gradient tool\r\n-Then keep on using mouse as you drag around. (Dragging to the right) not left because you will killing the image you want most.\r\n-Finally you will be creating the two images into one.\r\nNB:\r\n-You first get one and then place another photo having the same colors, \r\n-The place the second on top of the first one, \r\n-Recommended to be renaming our layers\r\n-Click on add layer mask bar below the layers.                        ', 'Week 1', '2021-04-21 15:16:17'),
(13, 'Day 5', '2018-B071-10042', '              GRAPHICS IN PHOTOSHOP\r\ncombining 2 images        \r\nopen the image with Photoshop\r\nctrl + j to copy the image.\r\ncut out the copied image using the magnetic tool or cutting tool\r\nmove the cut image to the original image. ', 'Week 1', '2021-04-21 15:16:19'),
(14, 'Day 1', '2018-B071-10009', '              COMPUTER GRAPHICS(ADVERT FOR GAS) \r\n\r\nThese were the steps for designing advert gas ;\r\n      â€¢	 open photoshop. click on file then title document name  \" advert gas\" set  background as white  and resolution as \" 300\"\r\n      â€¢Go to file ,click on place get any images of gas u want to use , add them to the document  \r\n      â€¢ Put the shape \" rectangle\" Get a pencil tool, add anchor point tool, drag, to add curved shapes\r\n      â€¢	Double tap on shape and add color\r\n      â€¢	After save\r\n     ', 'Week 2', '2021-04-21 15:20:55'),
(15, 'Day 1', '2018-B071-10013', '                                          COMPUTER GRAPHIC (ADVERT FOR GAS) \r\nWEEK 2\r\nDay 1\r\n            Activity\r\nDesigning an advert for Gas\r\nUsing Adobe Photoshop \r\n-Open Adobe Photoshop\r\n-Go to File\r\n-New\r\n-Name (Gas Advert)\r\n-Preset (International Paper)\r\n-Size A4\r\n-Width: 29.7cm\r\n-Height: 21cm\r\n-Resolution: 300pixels/cm\r\n-Color Mode: RGB color 8bit\r\n-Background contents: White\r\n-OK\r\n-We used pen tool for drawing curve\r\n-We used text for writing contents.\r\n-We used shape like rectangle, triangle, and circle among others\r\n\r\nNB: Always find more of designs from online, i.e. Google. Image samples of different designs.                       ', 'Week 2', '2021-04-21 15:21:10'),
(16, 'Day 1', '2018-B071-10042', '              COMPUTER GRAPHICS.\r\nGas Advert        \r\nopened a new work space and used shapes and placed some images using the place tool\r\nand created rules then used colors and text tool                       ', 'Week 2', '2021-04-21 15:21:30'),
(17, 'Day 1', '2018-B071-10038', 'COMPUTER GRAPHICS - Gas Advert \r\n\r\nOn this day I designed a Gas advert in Adobe photoshop.\r\nI used tools like; A move tool which moves a selection or layer. \r\n                          Type tool for texts. \r\n                           Shapes \r\nI added images and icons by clicking the file button, place embedded and then chose a folder which had the image or icon.\r\nI also added colors and shapes for designs.                                    ', 'Week 2', '2021-04-21 15:21:31'),
(18, 'Day 3', '2018-B071-10042', '              GRAPHICS\r\n\r\nLogos\r\nwe created logos using photoshops \r\ntools like pen tool \r\nand shape tool', 'Week 2', '2021-04-21 15:22:44'),
(19, 'Day 3', '2018-B071-10038', 'COMPUTER GRAPHICS - Logos \r\n\r\nOn this day I designed Logos in Adobe photoshop.\r\nI used tools like; A move tool which moves a selection or layer. \r\n                          Type tool for texts. \r\n                           Shapes \r\nI added a background to my logos.\r\nI also added colors.                                     ', 'Week 2', '2021-04-21 15:23:03'),
(20, 'Day 3', '2018-B071-10013', '                            COMPUTER GRAPHIC (LOGOS)        \r\nWEEK 2\r\nDay 3\r\n            Activity\r\nDesigning a Logo\r\nUsing Adobe Photoshop \r\n-Open Adobe Photoshop\r\n-File new \r\n-Name logo design\r\n-Preset-international paper\r\n-Size A4\r\n-Width 210 mm\r\n-Height 297mm\r\n-Resolution 300-px\r\n-Color mode RGB\r\n\r\n-Stroke â€“ is  like a border \r\n-Click at none, but you can also give it color like black, blue\r\nNB: Donâ€™t make something that is too complicated.\r\n-You can use the initials or the full name of the company\r\n-After give it a shape, and you can change its shape color, and send It behind.\r\n        ', 'Week 2', '2021-04-21 15:23:06'),
(21, 'Day 3', '2018-B071-10009', '              COMPUTER GRAPHICS(LOGOS)\r\n    \r\nThese were the steps of designing  a logo   \r\n   1. Open photoshop, file new give the document ,tittle, width ,length , resolution and background as white\r\n   2. Make a canvas\r\n   3.Draw a basic shape \r\n   4.Duplicate and  edit the shape\r\n   5. Add color with gradient\r\n   6. Group and duplicate the layers ,transform the shapes, group and duplicate the shapes again\r\n   7. Draw a rectangular shape and center align in the middle of the shapes and ad a text or a company name design the text with good fronts\r\n   8. then save ', 'Week 2', '2021-04-21 15:23:23'),
(22, 'Day 5', '2018-B071-10009', '              COMPUTER GRAPHICS(FLYERS)\r\n\r\n These were the steps of designing flyers;\r\n    1. Open photoshop\r\n    2.Select new canvas\r\n    3.Design the flyer\r\n    4.Customise the flyer\r\n     5. Save', 'Week 2', '2021-04-21 15:24:22'),
(23, 'Day 5', '2018-B071-10038', 'COMPUTER GRAPHICS (FLYERS) \r\n\r\nOn this day I designed flayers in Adobe photoshop.\r\nI used tools like; A move tool which moves a selection or layer. \r\n                          Type tool for texts. \r\n                           Shapes \r\nI added images and icons by clicking the file button, place embedded and then chose a folder which had the image or icon.\r\nI also added colors.                                     ', 'Week 2', '2021-04-21 15:24:42'),
(24, 'Day 5', '2018-B071-10042', '              COMPUTER GRAPHIC.\r\n\r\nFlyers\r\n        opened a new working space.\r\ngave it the dimensions and in landscape or horizontal\r\nused shapes and the pen tool to design  ', 'Week 2', '2021-04-21 15:24:46'),
(25, 'Day 5', '2018-B071-10013', '                                                        COMPUTER GRAPHIC (FLYERS)   \r\nWEEK 2\r\nDay 5\r\n      Activity\r\nDesigning Flyers\r\nUsing Adobe Photoshop \r\n-Open Adobe Photoshop \r\n-Go to File\r\n-New\r\n-Name: Flyer\r\n-Preset (International Paper)\r\n-Size A4\r\n-Width: 21cm\r\n-Height: 29.7cm\r\n-Resolution: 300pixels/cm\r\n-Color Mode: RGB color 8bit\r\n-Background contents: White\r\n-OK\r\n--we used icons,logos, shapes, texts and colors for designing flyers.                          ', 'Week 2', '2021-04-21 15:25:14'),
(26, 'Day 1', '2018-B071-10042', '              COMPUTER GRAPHICS\r\n\r\ncertificate.        \r\nopened a new work space and used standard paper (A4) landscape \r\nand created rules then started designing         ', 'Week 3', '2021-04-21 15:26:52'),
(27, 'Day 1', '2018-B071-10009', '              COMPUTER GRAPHICS(CERTIFICATE)   \r\nBelow were the steps of creating a certificate  ;\r\n   1.Open photoshop\r\n   2. Add a new canvas\r\n   3. Choose an A4 sheet with 300px resolution. \r\n   4. Use portrait size\r\n   5. Create borders for the certificate\r\n   6.Add color to the borders\r\n   7.Cutomise the document with certificate information\r\n   8. save the document', 'Week 3', '2021-04-21 15:27:55'),
(28, 'Day 1', '2018-B071-10013', '                                                        COMPUTER GRAPHIC (CERTIFICATE) \r\nWEEK 3\r\nDay 1\r\nActivity\r\nDesigning a Certificate\r\nUsing Adobe Photoshop \r\n-Open Adobe Photoshop\r\n-Go to File\r\n-New\r\n-Name (Certificate)\r\n-Preset (International Paper)\r\n-Size A4\r\n-Width: 29.7cm\r\n-Height: 21cm\r\n-Resolution: 300pixels/cm\r\n-Color Mode: RGB color 8bit\r\n-Background contents: White\r\n-OK\r\n\r\n-We used text for writing contents.\r\n-We used shape like rectangle, and circle among others\r\n-We used certificate frame for designing Certificates.\r\n\r\n\r\n\r\n\r\n\r\n\r\n                               ', 'Week 3', '2021-04-21 15:27:56'),
(29, 'Day 1', '2018-B071-10038', 'COMPUTER GRAPHICS (CERTIFICATE) \n\nOn this day I designed a certificate in Adobe photoshop.\nI used tools like; A move tool which moves a selection or layer. \n                          Type tool for texts. \n                           Shapes \nI added images and icons by clicking the file button, place embedded and then chose a folder which had the image or icon.\nI also added colors.                                     ', 'Week 3', '2021-04-21 15:30:43'),
(30, 'Day 3', '2018-B071-10013', '                                          COMPUTER GRAPHIC (PHOTO EDITING)  \r\nWEEK 3\r\nDay 3\r\nActivity\r\nPhoto Editing\r\nUsing Adobe Photoshop\r\nWhen editing a photo we donâ€™t place in the image. Instead we just open the photo i.e. (file>open>then choose a photo) \r\n-Open Adobe Photoshop\r\n-Go to file\r\n-Open the image\r\n-Making a copy of the image - (ctrl+j) \r\n-Making a copy Black and White â€“ (Ctrl+shift+u)\r\n   ', 'Week 3', '2021-04-21 15:31:53'),
(31, 'Day 3', '2018-B071-10009', '              COMPUTER GRAPHICS (PHOTO EDITING)    \r\nThe steps for photo editing included; \r\n â€¢	Open photoshop , click on file. open get an image u are are going to edit and place it\r\nâ€¢	Click the pencil tool\r\nâ€¢	Go along and select the image\r\nâ€¢	Control zero\r\nâ€¢	Right  click inside and make selection\r\nâ€¢	Unlock the layer\r\nâ€¢	Go to select (inverse)\r\nâ€¢	Backspace\r\nâ€¢	Control D\r\nâ€¢	Save as PSD\r\n ', 'Week 3', '2021-04-21 15:32:02'),
(32, 'Day 3', '2018-B071-10042', '              COMPUTER GRAPHICS \r\nPHOTO EDITING.        \r\nPhoto editing.\r\nClick file.\r\nOpen image\r\nclick pen tool and select the image.\r\nAfter selecting press control Zero.\r\nRight click and make selection.\r\nUnlock the layer then go to select and choose inverse.\r\nBack space\r\nthen save as psd.', 'Week 3', '2021-04-21 15:33:48'),
(33, 'Day 3', '2018-B071-10038', 'COMPUTER GRAPHICS -PHOTO EDITING\r\n\r\nOn this day I edited a photo in Adobe photoshop\r\nI made a copy of the image (ctrl j) and moved it to see the copy. \r\nI changed the color of the image by placing the fx then colour-overy.\r\nI added the background.\r\nThen added curves to the image by placing; Open button\r\n                                                                        Pen tool\r\n                                                                        Select image\r\n                                                                        Place control zero (0)\r\n                                     ', 'Week 3', '2021-04-21 15:33:52'),
(34, 'Day 5', '2018-B071-10013', '                                          COMPUTER GRAPHIC ( SHADOWS IN PHOTO EDITING) \r\nWEEK 3\r\nDay 5\r\n   \r\n    Activity\r\nPutting a shadow in Photo Editing\r\nUsing Adobe Photoshop \r\n-Open Adobe Photoshop\r\n-Go to file\r\n-Open the image\r\n-Making a copy of the image- (ctrl j) in the same position\r\n-From the layer put it at the back\r\n-Hold ctrl and play with the shape.\r\nChanging the color of the shadow image\r\n-Click FX\r\n-Click color overlay\r\n-I selected the color that i want.\r\n                       ', 'Week 3', '2021-04-21 15:34:58'),
(35, 'Day 5', '2018-B071-10009', '              COMPUTER GRAPHICS(SHADOWS IN PHOTO-EDITTING)      \r\nThe steps included;\r\n    â€¢	Control j on the  edited image\r\n    â€¢	Drag the image shadow and place it below the image\r\n   â€¢	Fx to give the shadow color\r\n   â€¢	Color overlay\r\n   â€¢	Select\r\n   â€¢	Black\r\n   â€¢	Ok\r\n', 'Week 3', '2021-04-21 15:35:00'),
(36, 'Day 5', '2018-B071-10042', '                            SHADOWS IN PHOTO EDITING.        \r\nMaking a shadow.\r\nControl J (make a copy)\r\nControl   hold to move it.\r\nColoring the shadow image (click on the image then click color overlay then choose color and press ok)        ', 'Week 3', '2021-04-21 15:35:08'),
(37, 'Day 5', '2018-B071-10038', 'COMPUTER GRAPHICS (SHADOWS IN PHOTO EDITING)   \r\n\r\nOn this day i made a shadow of an Image by;\r\n                                                                      Making a copy of the image (Control j )\r\n                                                                      Move the image in any direction (Control + the hold to move the image)\r\n I gave the shadow a color by clicking the image, colour and gave it color-overy.     ', 'Week 3', '2021-04-21 15:35:12'),
(38, 'Day 1', '2018-B071-10042', '              MAKING BACKGROUNDS IN PHOTO EDITING \r\nAdding a different background.\r\nClick on file and then select the background image then resize it.\r\n       ', 'Week 4', '2021-04-21 15:36:07'),
(39, 'Day 1', '2018-B071-10038', 'COMPUTER GRAPHICS (BACKGROUNDS IN PHOTO EDITING)\r\n\r\nI had to give my image a different background.\r\nHere I had backgrounds in some folder on my desk top.\r\nI had to click the file button, place imbedded button, selected a folder and chose a background.         ', 'Week 4', '2021-04-21 15:37:00'),
(40, 'Day 1', '2018-B071-10013', '                            COMPUTER GRAPHIC ( BACKGROUND IN PHOTO EDITING)  \r\nWEEK 4\r\nDay 1\r\n   Activity\r\nPutting background in Photo Editing\r\nUsing Adobe Photoshop \r\n-Open Adobe Photoshop\r\n-Go to file\r\n-Open the image\r\n-First zoom in to make the photo big and begin cutting\r\n-Using pen tool- for cutting the photo \r\n-After cutting right click\r\n-Make selection\r\n-OK\r\n-Go to select and click on it\r\n-Click inverse (shift ctrl l)\r\n-Double click on the padlock in the layer to unlock\r\n-Ok\r\n-Back space\r\n-Press Ctrl D- To remove moving lines\r\n-Place the Background e.g. image\r\nCutting a small part or space\r\n-Just cut it\r\n-Right click\r\n-Make selection\r\n-OK\r\n-Back space\r\n              ', 'Week 4', '2021-04-21 15:37:09'),
(41, 'Day 1', '2018-B071-10009', '              COMPUTER GRAPHICS( BACKGROUND IN PHOTO-EDITING) \r\n\r\nThese were the steps we used to design  background in photo- editing\r\n â€¢	Draw pen tool\r\nâ€¢	Right click\r\nâ€¢	Make selection\r\nâ€¢	Layers\r\nâ€¢	New file layer\r\nâ€¢	Solid color\r\nâ€¢	Ok\r\n ', 'Week 4', '2021-04-21 15:37:33'),
(42, 'Day 3', '2018-B071-10042', '              UI/UX DESIGNING (PROTOTYPING)\r\n        we did ui/ux design for a premier league application', 'Week 4', '2021-04-21 15:39:11'),
(43, 'Day 3', '2018-B071-10038', 'COMPUTER GRAPHICS (UX/UI DESIGNS) \r\n\r\nHere I made the UX design of a Premia league Application in Adobe photoshop. \r\n   Create new\r\n   Mobile button\r\n   Used iPhone X (1125x2436 px @ 300 ppi)\r\n   Then placed the create button.\r\n\r\nThen added different Application screens like; Splash screen, Home screen, Registration screen, and Team screen.\r\nThen added images of the team members, logo of the Premia league, different icons and texts in those different screens.\r\nThen I saved my application screens both as a pdf and picture.\r\n\r\n    \r\n         ', 'Week 4', '2021-04-21 15:39:12'),
(44, 'Day 3', '2018-B071-10009', '              COMPUTER GRAPHICS(UI AND UX) \r\nThese were  the steps for making ux/ui ;\r\n . Open  file photos\r\n. create layer designs\r\n. add additional graphics into your layer designs\r\n.Add layer styles  into the additional graphics.\r\n.we go to move tool we right click then we start to draw art boards we name them either home, screen and many more depending on what we are designing\r\n.we duplicate and start editing we remain with what we want\r\n.after we save\r\n\r\n         ', 'Week 4', '2021-04-21 15:39:26'),
(45, 'Day 3', '2018-B071-10013', '                                                                      COMPUTER GRAPHIC ( UI AND UX)  \r\nWEEK 4\r\nDay 3\r\nActivity\r\nDesigning UI and UX\r\nUser Interface and User Experience\r\nItâ€™s basically used for Designing applications\r\nDifferences between UI/UX\r\nUI- This is how good a website looks or an interface looks. \r\nThis is the normal interface that we see when reading or surfing through it\r\nUX-This is how you feel when using the interface, i.e. is everything accessible, \r\nThis is how easy you can access the elements\r\nUsing Adobe Photoshop \r\n-Open Adobe Photoshop\r\n-Go to File\r\n-New\r\n     -Name (UI and UX for Mogas)\r\n-Preset - select Mobile and Devices (Mobile Apps)\r\n-Size A4\r\n-Width: 240 pixels\r\n-Height: 550 pixels\r\n-Resolution: 300pixels/cm\r\n-Color Mode: RGB color 8bit\r\n-Background contents: White\r\n-OK\r\n\r\n-We used text for writing contents.\r\n-We used shape like rectangle, image, logos and circle among others\r\n-We used different colors for making it look nice.\r\n\r\n                                      ', 'Week 4', '2021-04-21 15:39:42'),
(46, 'Day 5', '2018-B071-10042', '                                          ILLUSTRATOR\r\nFACE SKETCHING        \r\n\r\n\r\nFace sketching. \r\nOpen image.\r\nResize.\r\nLock layer.\r\nCreate another layer.\r\nGo to shapes and draw eclipse shape and resize to make it small.\r\nThen select it and go to basics select new brush and use art brush and click okay.\r\nClick on paint brush.\r\nDelete then eclipse shape.\r\nGetting the size of the brush.\r\nDouble click to change the fedelity (smoothness of the brush).\r\nFor parts to shade use pencil tool\r\nother user the paint brush.\r\n\r\nAdding curves to the image.\r\nClick the pen tool.\r\nGo on and select or make a curse of your choice.\r\nControl zero.\r\nRight click inside and make selection.\r\nGo to layer â€“ New fill layer the solid color.\r\nPlace okay and choose color\r\n\r\nAdding different colors.\r\nMake a copy.\r\nDouble click and add color.                ', 'Week 4', '2021-04-21 15:44:33'),
(47, 'Day 5', '2018-B071-10038', 'FACE SKETCHING \r\n\r\nHere I did the face sketching using Adobe illustrator.\r\nSelected the sketching tools; Pencil tool (for shading the hairy parts) and paint brush (for sketching).\r\nI resized the image (click shift, then the edges and resize) \r\nLocked the image.\r\nCreated the new layer\r\nCreated a brush (paint brush) by first going to the ellipse tool, zoom out, create new layer, zoom in, resize, zoom out.\r\nClick basics, create a brush(Art brush), click ok.\r\nThen go to the paint brush and delete the ellipse tool.\r\nDouble click on the paint brush to choose the best fidelity of the brush.\r\nThen sketch using the paint brush and shade the hairy parts with the  pencil tool.\r\nAfter save as a pdf for editing and as an image(Jpeg).\r\n     ', 'Week 4', '2021-04-21 15:45:50'),
(48, 'Day 5', '2018-B071-10009', '              FACE SKETCHING IN ILLUSTRATOR  \r\n\r\nThese were the steps for face sketching;\r\n  â€¢	 open illustrator then File\r\nâ€¢	Open\r\nâ€¢	Lock the image\r\nâ€¢	Create layer\r\nâ€¢	Shapes(eclipse  draw) (to determine the  size of paint brush)\r\nâ€¢	Black color\r\nâ€¢	Resize it\r\nâ€¢	Basic\r\nâ€¢	New brush\r\nâ€¢	Art brush then ok then ok again\r\nâ€¢	Click on paint brush then draw\r\nâ€¢	Delete eclipse tool (click on it then back space)\r\n', 'Week 4', '2021-04-21 15:46:05'),
(49, 'Day 5', '2018-B071-10013', '                                          FACE SKETCHING IN ILUSTRATOR  \r\nWEEK 4\r\nDay 5\r\nActivity\r\nFace Sketching \r\nUsing illustrator\r\nSketching the whole images Using Adobe Illustrator:\r\n-Open illustrator\r\n-Go to file\r\n-If you are not seeing the layer \r\n-First click>Essential on top bar, or in menu bar>Automation >Layer\r\n-Placing images and Finding layers\r\n-Creating a brush, first lock the first layer reason, is not to interfere with the work\r\n1.	Create layer and after create brush>on shape tool>click ellipse tool>\r\n2.	Draw and give it black background colour>< it determines the size and type of brush to use while sketching>\r\n3.	Make the shape very small, according to the brush you want to use>\r\n4.	NB mark sure shape is selected to make a brush, then go to basic bar>\r\n5.	Click create new brush>click art brush>OK>OK>click on brush tool / paint brush>\r\n6.	Draw to see the sample of the brush you have created, anywhere in your image>delete shape after creating brush, and also delete the sample paintbrush you have created, delete them all>\r\n7.	Zoom in and then start to draw, â€œwhen drawing start with face and hair comes lastâ€ double click brush tool, for more options., this displays fidelity, which increases on the straightness of the lines when drawingâ€> \r\n8.	Keep on drawing different lines and features on the images, â€œfor mouth reduce the fidelityâ€\r\n9.	Eye iris, eye rushes, and the hair we draw there sketch using the pencil tool, also under paintbrush. â€œTrick with pencil toolâ€ where you start from drawing is where you must also end with your line, i.e. the end point should meet the first point. â€œafter give it a colour>\r\n10.	For that light hair just on fore face we just use paint brush, draw the major thick lines and curves on the light hair on face. Size of the paintbrush keeps on reducing it, according to the hair that you are drawing; you can also draw few lines and then paste them all around the forehead, they will keep on accumulating.\r\n', 'Week 4', '2021-04-21 15:46:24'),
(50, 'Day 1', '2018-B071-10038', 'SHADING IN FACE SKETCHING\r\n\r\nHere I shaded my image using a pencil tool.\r\nFirst highlight\r\n               Click object\r\n               Expand appearance \r\nGo to windows. \r\nClick path finder  \r\nClick Merge(To make the photo into one) \r\nClick divide(To delete unwanted lines or points) \r\nLock the original copy\r\nDrag layer 2 into the new layer and lock it.\r\nLett click layer 2 and create a new layer (layer 4) \r\nPlace the image \r\nSelect the image.\r\nGo to Image trace, click 16colors(to get the shadows).\r\nLock layer 4\r\nAnd create layer 5 for shading.\r\nHighlight the whole face with a pencil tool and give it a general color, then shade other parts.\r\nThen save either as a pdf or Jpeg. ', 'Week 5', '2021-04-21 15:46:39'),
(51, 'Day 1', '2018-B071-10042', '              Shading in face sketching         \r\nShading.  \r\nHighlight â€¦. objectâ€¦.expand appearance.\r\nGo to windows then pathfinder and merge then divide.\r\nLock the original copy.\r\nDrag layer 2 into a new layer and lock the copy.\r\nLeft click on layer 2 and create a new layer.\r\nBring and palace the original.. click on it then go to image trace and choose 16 colours.', 'Week 5', '2021-04-21 15:46:52'),
(52, 'Day 1', '2018-B071-10009', '              SHADING IN FACE SKETCHING\r\n\r\nThese were the steps of shading the sketched image;\r\n â€¢	Left click layer 2 then drag  it to make a copy  lock the copy\r\nâ€¢	Highlight\r\nâ€¢	Object\r\nâ€¢	Expand appearance to gather all lines\r\nâ€¢	windows\r\nâ€¢	path finder\r\nâ€¢	then image\r\nâ€¢	divide to erase all unnecessary lines\r\nâ€¢	click  on layer 2 and make new layer\r\nâ€¢	tracing results\r\nâ€¢	create layer 5 for shading\r\n', 'Week 5', '2021-04-21 15:46:57'),
(53, 'Day 1', '2018-B071-10013', '                                          SHADING IN FACE SKETCHING      \r\nWEEK 5\r\nDay 1\r\nActivity\r\nShading Face Sketching \r\nUsing illustrator\r\nShading a sketched image\r\nSteps followed\r\n\r\nStep 1: \r\nOpening sketched layer, \r\nStep 2:\r\nPlace the original of sketched layer into the layer of sketched image, this will create layer 1 still.\r\nStep 3:\r\nDrag layer 1 to in new layer icon, and this will create layer 2, then lock layer 3, after \r\nStep 4:\r\nCreate new layer that will be layer 4 that will be between layer 2 and its copy layer 3\r\nPlace the original image \r\n<File>place>then select the image\r\nThe importance is to make the color or tone of the sketch, after click on image trace>click 16 colors.\r\nNB: After all that, make a copy of the original sketch layer, thatâ€™s layer 2 then drag it to new layer to create a duplicate on, layer from day three, you make its copy\r\nAfter all that, create a new layer: and then use a pencil tool to draw across the major line on head, after give it a primary color, of fill color to your sketch<\r\nNB: after giving it a background color, then use eye dropper tool, to drop colors from the original image, with 16 colors. All this work is done on the layer 4 now\r\nSo all the shadings we do on the image should be copied from the original image, as you use eye dropper tool.\r\nNB1: Always doesnâ€™t forget to lock layer two copy> \r\nNB2: To create layer four you must be in layer 2 not copied one and then, click on new layer\r\nConclusion: steps.\r\nOpen the sketch you did.> drag it into new layer on top>duplicate it and lock the copy two>\r\n>click original image\r\nFor braids or Hair:\r\nThis is done at the end of the sketch, editing the braids, or hair.\r\nCreate a new brush, â€œclick in shape tool, select ellipse, then draw the sketch, after, click on basic, then new brush, >click art brush> ok>ok> then.> give it background color â€œwhite in color>then when drawing hair braids, >paintbrush,>draw lines> as you follow the pattern of the braids, or hair>keep on drawing the lines along the hair, and finish up the whole head.\r\nAnother way for creating braids. On the head:\r\nYou can decide using curves, instead of the lines, when the braids are in form of pencil you use curves. And if itâ€™s straight on the head, you use straight small lines.\r\n\r\n', 'Week 5', '2021-04-21 15:47:49'),
(54, 'Day 3', '2018-B071-10009', '              INSTALLING XAMPP AND WORDPRESS        \r\n\r\nCMS-content management system\r\n/wp-login.php to check for word press website\r\nLocalhost/phpmyadmin/ to check for database- free software tool written in php\r\nMysql -is a database language\r\nHtdocs-on server itâ€™s called public html\r\nExport then go is how to download a database\r\nCpanel- online server it has a database its where hosting takes place\r\n\r\n   The following were the steps to  install xampp and wordpress\r\n\r\nâ€¢	word press install from either disk or web browser\r\nâ€¢	xampp  install\r\nâ€¢	open xampp  and start apache and Mysql\r\nâ€¢	copy zipped word press 5.6.2\r\nâ€¢	open local disk c:-xampp-htdoc\r\nâ€¢	paste it\r\nâ€¢	unzip\r\nâ€¢	word press (rename)the name of the database  to use\r\n', 'Week 5', '2021-04-21 15:48:40'),
(55, 'Day 3', '2018-B071-10038', 'INSTALLED XAMPP AND WORDPRESS\r\n\r\nINSTALLED XAMPP\r\nGo to Apache Friends website\r\nClick the download button\r\nDouble click the downloaded file\r\nClick ok\r\nClick Next buttons\r\nSelect the language for Xampp control panel.\r\nClick Next buttons\r\nClick Allow access button\r\nclick Finish\r\n         We then configured Xampp on the windows  by clicking starting the Apache and MySQL.\r\n\r\nINSTALLED WORDPRESS\r\nGo to Wordpress.org\r\nInstalling WordPress\r\nPut database name I created in Xampp (Default name for xampp is root)\r\nThen create a password.\r\nClick submit.\r\nPut the site title, project user name, password , confirm password and email for recovery.\r\nThen click WordPress.\r\nClick log in and continue\r\nGo to your browser and type localhost/php my Admin\r\nClick on database and put database name \r\ncreate.\r\nStart calling database name in your browser. ', 'Week 5', '2021-04-21 15:49:41'),
(56, 'Day 3', '2018-B071-10042', '              Web design\r\ninstalling Xamp and word press        \r\nWordpress.\r\nTo download word press go to wordpress.org.\r\nInstalling wordpress\r\nput the database name you created in xamp.\r\nDefault username for xamp is root.\r\nDefault password is must be deleted.\r\nThen click submit.\r\nPut the site title\r\nput your project user name.\r\nPut your email for recovery.\r\nThen click wordpress.\r\nClick login and continue.\r\nTo view your site click on top left on your site name.', 'Week 5', '2021-04-21 15:50:52'),
(57, 'Day 3', '2018-B071-10013', '                                          INSTALLING XAMPP AND WORDPRESS  \r\nWEEK 5\r\nDay 3\r\n   Activity\r\n-Introduction to Website designing using wordpress \r\n-Installing xampp server and wordpress on my operating system used for Web Development and database development.\r\n Website Designing /Development\r\nThe requirements needed when creating a website:\r\nWe studied about requirements that are needed to design a website and are as follows; servers, languages and platforms. Under servers we used xampp server, languages we used was Wordpress. We managed to use word press with the help of the xampp server and designed a website called Nile post for News.\r\nInstallation of Xampp Server\r\nXampp  is a free and open source cross-platform web server solution stack package developed by apache friends, consisting mainly of the apache http server, mariadb database, and interpreters for scripts written in the php and perl programming languages. Xampp stands for cross-platform (x), apache (a), Maria db (m), php (p) and perl (p). It is a simple, lightweight apache distribution that makes it extremely easy for developers to create a local web server for testing and deployment purposes. Everything needed to set up a web server â€“ server application (apache), database (Maria db), and scripting language (php) â€“ is included in an extractable file. \r\nXampp is also cross-platform, which means it works equally well on Linux, mac and windows. Since most actual web server deployments use the same components as xampp, it makes transitioning from a local test server to a live server extremely easy as well\r\nSteps on how install xampp server\r\n-Download the setup from this link https://www.apachefriends.org/index.html\r\n-Click on the download link for xampp\r\n-Click \"save\" and wait for your download to finish.\r\n-Open CD or DVD drive from my computer. Install the program, and click on \"run.\"\r\n-Accept the default settings. A command will open and offer an initial installation prompt. Just hit the enter key, and accept the default settings.\r\n-Start the xampp control panel.\r\n-Start the apache and MySQL components. You can also start the other components, if you plan to use them.\r\n-Verify the apache install, by clicking on the apache administrative link in the control panel.\r\n-Verify the MySQL installation, by clicking on the MySQL administrative link in the xampp control panel.\r\n-Installation of Word press Software\r\nThis is done after the installation of xampp server. The following steps were taken when installing Wordpress.\r\n-Start the apache and MySQL of the xampp server.\r\n-I copied the Wordpress software (wordpress-5.6.zip) which was given to us by our trainee and went to local disk > xampp folder then htdocs folder then i pasted it there.\r\n-I extracted the zipped file wordpress-5.6.zip as a window explorer copped it and pasted it back in the htdocs folder and it extracted its self and renamed it to nilepost.\r\n-Then went to my web browser and typed localhost/phpMyAdmin and created a database called nilepost.\r\n-I opened a new web browser and typed localhost/nilepost. It will open the press letâ€™s go \r\nThen i renamed the database to nilepost, user name to root, password none, database host to localhost then submit \r\nThen renamed the site title to NBS, password to okwirronn, email to ronaldokwir1997@mail.com then install Wordpress. \r\n-After the Wordpress completing the installation then i logged in to the Wordpress i created and started creating the website from the dashboard.\r\n         ', 'Week 5', '2021-04-21 15:51:32'),
(58, 'Day 5', '2018-B071-10009', '              DESIGNING A NEWS WEBSITE\r\n\r\nThese were the steps for designing  a  news website;\r\n\r\nâ€¢	word press installation\r\nâ€¢	xampp  installation\r\nâ€¢	open xampp  and start apache and Mysql\r\nâ€¢	copy zipped word press 5.6.2\r\nâ€¢	open local disk c:-xampp-htdoc\r\nâ€¢	paste it\r\nâ€¢	unzip\r\nâ€¢	word press (rename)\r\nâ€¢	go to browser put localhost/phpmyadmin\r\nâ€¢	name the database create\r\nâ€¢	localhost/name of the database\r\nâ€¢	posts\r\nâ€¢	categories\r\nâ€¢	insert and add\r\nâ€¢	then all posts\r\nâ€¢	after click on setting then post â€“category-assign\r\nâ€¢	featured image-publish\r\nâ€¢	appearance\r\nâ€¢	menus-save-categories-view all-select all-add to menus-go to theme install activate\r\n\r\n\r\n\r\n\r\n\r\n\r\n        ', 'Week 5', '2021-04-21 15:52:50'),
(59, 'Day 5', '2018-B071-10038', '               DESIGNED  A NEWS WEBSITE IN WORDPRESS\r\n\r\nI started by creating a WordPress Username and password to be able to log in.\r\nI designed a news website in WordPress with a title NASH POST.\r\nI started by uploading an appropriate WordPress theme, then my WordPress Dashboard and got the necessary features for use like; Post, media, pages, comments, appearance, plugins, users, tools and settings and for a news website we use posts not pages.\r\nI put my Categories by going to the dashboard; Posts button, categories button and added categories like ( NEWS, BUSINESS, EAST AFRICA, GLOBAL, SPORTS and LIFESTYLE), clicked the Apply button.\r\nI then put my posts in categories by going to the dashboard, Posts button, Add new button I gave my posts titles like(2021 AFCON QUQLIFIERS) then I explained more to the related title, I chose a category like(SPORTS) and then clicked the Publish button to publish my post.\r\nI created the Main menu and Sub categories as drop downs from the categories on my site by going to the Dashboard, Appearance button, Menus button, Menu structure, Menu settings, dragged sub categories to the right for drop downs and then Save menu button.\r\nI also added plugins by going to the Dashboard, Plugin button, install plugin button. \r\nI also customized my website theme to make it more beautiful and organized.\r\nThen published everything that was needed for a news website.                                                                                                                                                                                                         ', 'Week 5', '2021-04-21 15:52:57'),
(60, 'Day 5', '2018-B071-10042', '                                          designing a NEWS WEBSITE IN WORD PRESS        \r\nAfter installing word press we created or designed a news website using word press.\r\n\r\nHow to add a theme.\r\nGo to your dashboard\r\nclick on appearance then choose themes.\r\nClick add new then upload theme.\r\nChoose fileâ€¦.open and then click install now.\r\nActivate after installation and then preview your site.\r\n\r\nCreating menus.\r\nGo to appearance and click menus.\r\nGo to menu name and write main menu then create.\r\nClick on categoriesâ€¦.click view all and select all the then click add menu\r\nClick all the buttons under menu settings and save menu.\r\nGo to appearance and click on anything and activate.\r\nAfter go back to appearance and click on menus then select the one you want and drag then save and view.\r\n\r\nCreating posts.\r\nGo to post and add categories.\r\nType in the space provided and click add category.\r\n\r\nCreating posts.\r\nGo to all posts and trash the defaults ie Hello world.\r\nClick on Add the tittle and the description \r\nclick on posts and select the category.\r\nAdd featured image and then publish.\r\n\r\nCreating pages.\r\nGo to pages.\r\nAdd new.\r\nAppearances.\r\nMenusâ€¦. Menu structure.. click all create menu.\r\nGo to pages select all add to menu.                ', 'Week 5', '2021-04-21 15:53:11'),
(61, 'Day 5', '2018-B071-10013', '                                                                                    DESIGNING NEWS WEBSITE    \r\nWEEK 5\r\nDay 5\r\n    Activity\r\n \r\nDesigning News Website in the Dashboard.\r\nThe following are the activities i performed when i was designing my websites in the dashboard;\r\nI started by creating categories\r\n-I created categories from the dashboard then posts > categories. Then i created many categories like Africa, Asia, business, Europe, jobs, Kenya, middle east, opinions, place-it, Rwanda, south Sudan, sports, technology, the American, world cup and many others \r\n     \r\n      Creation of posts (web pages)\r\n-When i was creating posts or web pages; from the dashboard i went to posts > all posts then add new post\r\n-Then i added text in the add title and text, images from set featured image in my web page i created and attached a category on the web page then finally published it. There are many web pages i created and attached them to their categories\r\n     \r\n         Adding menus to the website\r\nI added menus to my website these are the steps i followed when adding menus;\r\n-When in the dashboard, go to appearance > menus then added the main menu.\r\n-When in the menu i added a custom links that would help me access the categories and the web pages i had created. And the custom links i created were BUSINESS, NEWS, TECH, EAST AFRICA, GLOBLE, SPORTS, and OPINIONS.\r\n-After adding the custom links, then attached the categories and the web pages by drugging them at the left and then save them \r\n\r\n           Adding of themes\r\nDuring my industrial training, i leant how to add themes in the nilepost i was creating and the following are the steps i was following when adding themes;\r\n-When in the dashboard, i went to appearance > themes then add new > upload theme > choose file. Then i went to the folder where i put my theme files then i choose it and then open > install now after installation then activate. I went back to the dashboard and visited website and the theme was applied. \r\n        ', 'Week 5', '2021-04-21 15:53:56'),
(62, 'Day 1', '2018-B071-10009', '              EDITED  A WEBSITE USING ELEMENTOR IN A  COMPANY WEBSITE     \r\n\r\n\r\nâ€¢	word press installation\r\nâ€¢	xampp  installation\r\nâ€¢	open xampp  and start apache and Mysql\r\nâ€¢	copy zipped word press 5.6.2\r\nâ€¢	open local disk c:-xampp-htdoc\r\nâ€¢	paste it\r\nâ€¢	unzip\r\nâ€¢	word press (rename)\r\nâ€¢	go to browser put localhost/phpmyadmin\r\nâ€¢	name the database create\r\nâ€¢	localhost/name of the database\r\nâ€¢	go to pages-add new publish\r\nâ€¢	appearance-menus-main menus-create menus\r\nâ€¢	the pages-view all-select all-add to menus\r\nâ€¢	elementor (itâ€™s a page builder)\r\nâ€¢	insert a theme\r\nâ€¢	click on any page\r\nâ€¢	edit page\r\nâ€¢	edit with elementor\r\nâ€¢	click on plus\r\nâ€¢	clicks on any division you want\r\nâ€¢	select text any thing  after update\r\n', 'Week 6', '2021-04-21 15:59:19'),
(63, 'Day 1', '2018-B071-10013', '                                                        EDITTED A WEBSITE USING ELEMENTOR\r\nWEEK 6\r\nDay 1\r\n   Activity\r\n  \r\n   Edited a Website using Elementor\r\n- Elementor is a page builder or website builder\r\n-We use Elementor because website is made out of grid that is row and Colom\r\n- Elementor also helps us to build custom block\r\n-Click on Elementor\r\n        \r\n       For creating Home page\r\n-From the website click on Home\r\n-Click Edit\r\n-Then click edit with Elementor\r\n-Click on  \r\n-I began by designing Home page with Elementor.\r\n\r\n                        ', 'Week 6', '2021-04-21 15:59:24'),
(64, 'Day 1', '2018-B071-10038', '               EDITED A  COMPANY WEBSITE USING ELEMENTOR\r\n\r\nI started by creating a WordPress Username and password to be able to log in.\r\nI stared by adding the plugins by going to the Dashboard, Plugin button, Add new button, install plugin button (I installed Elementor), activate plugin button so I activated Elementor to build and edit my company website.\r\nI built and edited my company website with Elementor in WordPress and I called it VHEAKY\'S CLOSET.\r\nI created my Pages by going to the dashboard; Pages button, Add new button and added pages like (HOME, ABOUT US, CONTACT US, NEWS FEEDS), clicked the Apply button.\r\nI added my pages to menu by going to the dashboard, Appearance button, Menus button, Menu structure Click All button then Create menu button.\r\nThen went to the Pages button, Select All button and then clicked the Add to menu button.\r\nI edited my site by going to the site, click any page like ABOUT US, click edit page, click edit with Elementor , Elementor and it\'s features will appear on the left side of the site then start editing.\r\nThe menu appear appeared, click   circle , select your structure button from the menu, type a text, click in the text box, drag text editor, drag image according to the way i wanted my site to look like.            ', 'Week 6', '2021-04-21 15:59:32'),
(65, 'Day 1', '2018-B071-10042', '              Edited the website using elementor        \r\nits an editing tool used in WordPress to make work or editing easy and first', 'Week 6', '2021-04-21 15:59:33'),
(66, 'Day 3', '2018-B071-10038', '              ADDED PLUG-INS IN A WEBSITE \r\n\r\n\r\nI started by trying different plugins to my company website.\r\nI then found Elementor suitable and easier to use.\r\nI added the plugin by going to the Dashboard, Plugin button, Add new button, install plugin button (I installed Elementor), activate plugin button so I activated Elementor to build and edit my company website.\r\nI built and edited my company website with Elementor in WordPress and I called it VHEAKY\'S CLOSET.       ', 'Week 6', '2021-04-21 16:01:31'),
(67, 'Day 3', '2018-B071-10013', '                                          ADDING IN PLUGINS IN A WEBSITE   \r\nWEEK 6\r\nDay 3\r\n    Activity\r\n  \r\n  Adding in plugins in a website\r\n-From the website dashboard\r\n-Click Plugins\r\n-Add new\r\n-Upload plugin\r\n-Browser and select the plugin from where it is located \r\n-Install now\r\n-Activate plugin\r\n                     ', 'Week 6', '2021-04-21 16:02:29'),
(68, 'Day 3', '2018-B071-10042', '              ADDING PLUGINS IN A WEBSITE and finishing the website.        \r\nPlugins functionalities that make your website to look good e.g adding facebook posts contacts.\r\nAdding more features.\r\nGot to dashboard.\r\nClick appearance then choose customize.\r\nGo to site identity.\r\nPlugins.\r\nGo to plugins.\r\nAdd new.\r\nUpload plugins\r\ninstall.\r\nActivate the plugin.', 'Week 6', '2021-04-21 16:02:58'),
(69, 'Day 3', '2018-B071-10009', '              ADDING IN PLUGINS IN A WEBSITE  \r\nThese were the steps to add plugins in a company website;\r\n\r\n      1. Click on plugins\r\n      2. Go to add new\r\n       3. Then upload \r\n       4. activate plugins', 'Week 6', '2021-04-21 16:03:50'),
(70, 'Day 5', '2018-B071-10009', '              WE  RECEIVED OUR CERTIFICATES AND WE WAITED FOR OUR SUPERVISOR      \r\n we were given our certificates as a sign of congratulating us on completing our internship by our company head .  ', 'Week 6', '2021-04-21 16:06:57');
INSERT INTO `logbook` (`id`, `dateofactivity`, `student_id`, `activities`, `weeknumber`, `dateofentry`) VALUES
(71, 'Day 5', '2018-B071-10038', '              WE RECIEVED OUR CERTIFICATES AND WAITED FOR OUR SUPERVISOR\r\n     \r\nThis was the last day of Internship. \r\nOn this day I received  my Certificate from Mr. Innocent the CEO WANRAN INC.\r\nI also waited for my supervisor on the same day.', 'Week 6', '2021-04-21 16:07:11'),
(72, 'Day 5', '2018-B071-10042', '           final day.\r\nwe presented our websites \r\nwe received our certificates and intern got done and waited for the supervisors who didn\'t come        ', 'Week 6', '2021-04-21 16:07:43'),
(73, 'Day 1', '2017-B071-10060', 'Activity\r\nTo create a business card\r\nTo learn how to implement various designs in a business card.\r\nTo create various designs in a business card to improve on creativity.\r\nTo learn simple shortcuts implemented in Photoshop.\r\n\r\nLessons Learnt\r\nLearnt how to create a business card.\r\nLearnt how to implement various designs in a business card.\r\nLearnt the basic creativity skills.\r\nLearnt simple shortcuts used in Photoshop to improve efficiency.\r\n', 'Week 1', '2021-04-24 13:29:06'),
(74, 'Day 2', '2017-B071-10060', '              To practice business cards of diffrerent companies.\r\n\r\nTo learn simple shortcuts implemented in photoshop.\r\n\r\nTo view various designs for inspiration.  \r\n\r\nTo create a flyer in Photoshop.\r\n\r\nTo learn various simple designs in a flyer.\r\n\r\nTo change the orientation of the page layout from landscape to portrait.\r\n\r\nTo see the difference between flyers and business cards.\r\n      ', 'Week 1', '2021-04-24 13:34:39'),
(75, 'Day 1', '2017-B071-10060', 'Activity\r\n\r\nTo create a flyer in Photoshop.\r\n\r\nTo learn various simple designs in a flyer.\r\n\r\nTo change the orientation of the page layout from landscape to portrait.\r\n\r\nTo see the difference between flyers and business cards.\r\n\r\nLessons learned\r\n\r\nCreated flyers of different companies.\r\n', 'Week 2', '2021-04-24 14:46:00'),
(76, 'Day 2', '2017-B071-10060', 'Further practice in other different dimensions and designs like creating posters, Christmas cards, certificates.', 'Week 2', '2021-04-24 14:47:45'),
(77, 'Day 3', '2017-B071-10060', 'Activity\r\n \r\nTo design simple logos using names, initials.\r\n', 'Week 2', '2021-04-24 14:49:40'),
(78, 'Day 4', '2017-B071-10060', 'UI/UX Design\r\n\r\nActivity\r\n\r\nIntrocution to user experience and design and its application.\r\n\r\nTo design simple application layouts.\r\n\r\nTo design sample pages of the application and see the differences in their layouts.\r\n\r\nTo design a splash screen of an application using Photoshop.\r\n\r\nTo design a home screen.\r\n\r\nTo download various icons to use in home screen.\r\n\r\nTo browse through various icons to select the appropriate icon for a particular interface.\r\n', 'Week 2', '2021-04-24 14:51:20'),
(79, 'Day 5', '2017-B071-10060', 'Lessons learnt\r\n\r\nMobile app layout as its being designed\r\n\r\nBasic steps taken towards the mobile app completion.\r\n\r\nHow a splash screen looks like.\r\n\r\nDesigned a home screen of a mobile app using Photohop\r\n', 'Week 2', '2021-04-24 14:52:32'),
(80, 'Day 6', '2017-B071-10060', 'designing the application', 'Week 2', '2021-04-24 14:54:06'),
(81, 'Day 1', '2017-B071-10060', 'more practice', 'Week 3', '2021-04-24 14:55:03'),
(82, 'Day 2', '2017-B071-10060', 'personal practice', 'Week 3', '2021-04-24 14:55:59'),
(83, 'Day 3', '2017-B071-10060', 'more practice', 'Week 3', '2021-04-24 14:56:46'),
(84, 'Day 4', '2017-B071-10060', 'Web Design using Content Management System (WordPress)\r\nActivity \r\nInstallation of XAMPP.\r\n\r\nOpen XAMPP, start apache and MySQL.\r\n\r\nOpen browser and type localhost/phpmyadmin,\r\n\r\nCreate database in phpmyadmin.\r\n\r\nClick on databases: -click create, type database name and click create.\r\n\r\nInsert a copy of the zipped wordpress in Xampp/htdocs (all CMS projects are stored in this location during development.) N.B : the default location is C:XAMPPhtdocs------ where C is the location of the partition of the operating system which can be changed by the user, XAMPP is the software folder used to run CMS and htdocs is the folder for saving projects, ------ is the project that you have created with any name.\r\n\r\nCalling your project in the browser.\r\n\r\nOpen your browser like internet explorer, Mozilla firefox and type localhost/project name.\r\n\r\nDatabase configuration screen\r\n\r\nDatabase name (same name as the database you created in phpmyadmin).\r\n\r\nUser name type root (default username for phpmyadmin).\r\n\r\nPassword leave it blank (default password for the database is not there/doesnâ€™t exist).\r\n\r\nLeave the rest as they are.\r\n\r\nClick submit.\r\n', 'Week 3', '2021-04-24 15:16:04'),
(85, 'Day 5', '2017-B071-10060', 'Day 4\r\nSYSTEM ADMINISTRATTION\r\n', 'Week 3', '2021-04-24 19:23:24'),
(86, 'Day 1', '2018-B01-10044', 'Verification of cameras, an NVR and mouse equipment that had been brought at rack-mount (checking if all the quantity ordered for was indeed delivered and whether they hadnt been tampered with)', 'Week 1', '2021-04-29 17:28:28'),
(87, 'Day 1', '2018-B01-10044', 'Verification of cameras, an NVR and mouse equipment that had been brought at rack-mount (checking if all the quantity ordered for was indeed delivered and whether they hadnt been tampered with)', 'Week 1', '2021-04-29 17:28:50'),
(88, 'Day 2', '2018-B01-10044', 'How an NVR (Network Video Recorder)works (camera installation)\r\nNVR systems record and store video footage directly from the network it lives on. These systems work with an advanced type of camera, called IP cameras. \r\nIP cameras can actually capture and process video and audio data themselves.1                ', 'Week 1', '2021-04-29 17:30:32'),
(89, 'Day 3', '2018-B01-10044', '             \r\n Windows operating system installation on clients pcs        ', 'Week 1', '2021-04-29 17:31:18'),
(90, 'Day 4', '2018-B01-10044', '             \r\n Windows operating system installation on clients pcs\r\nManaging the Rackmount website which involves posts latest stock, adding images to the site so as to get more clients online        ', 'Week 1', '2021-04-29 17:32:28'),
(91, 'Day 5', '2018-B01-10044', '              \r\nComputer cleaning and servicing using a universal foam cleaner,  blowers and WD-40 at URS B Kampala        ', 'Week 1', '2021-04-29 17:33:06'),
(92, 'Day 6', '2018-B01-10044', '        \r\nComputer cleaning and servicing using a universal foam cleaner,  blowers and WD-40 at URS B Kampala        ', 'Week 1', '2021-04-29 17:33:45'),
(93, 'Day 5', '2018-B071-10013', '                            \r\n                 WEEK 6\r\nDay 5\r\nActivity\r\nWe received our Certificates and waited for our supervisor Mr.Kasozi Joseph Brian.       ', 'Week 6', '2021-05-02 15:37:17'),
(94, 'Day 5', '2018-B071-10013', '              WEEK 6\r\nDay 5\r\nActivity\r\nWe received our Certificates and waited for our supervisor Mr.Kasozi Joseph Brian\r\n        ', 'Week 6', '2021-05-02 15:39:15'),
(95, 'Day 1', '2018-B071-10022', '              meeting with group members and supervisors         ', 'Week 1', '2021-05-05 12:50:16'),
(96, 'Day 1', '2018-B071-10001', 'meeting with the group members and supervisors', 'Week 1', '2021-05-05 12:52:13'),
(97, 'Day 1', '2018-B071-10001', '          ', 'Week 1', '2021-05-05 12:52:47'),
(98, 'Day 1', '2018-BO71-10026', 'Meeting with the group  members and supervisors', 'Week 1', '2021-05-05 12:54:45'),
(99, 'Day 1', '2018-BO71-10026', 'Meeting with the group  members and supervisors', 'Week 1', '2021-05-05 12:54:47'),
(100, 'Day 2', '2018-BO71-10026', '            Allocation of activities among the group members        ', 'Week 2', '2021-05-05 12:58:27'),
(101, 'Day 1', '2018-B01-10044', 'Windows operating system installation on a clients pc', 'Week 2', '2021-05-05 14:10:12'),
(102, 'Day 2', '2018-B01-10044', 'Camera installation at ESP (Expanding Social Protection), Wandegeya Kampala', 'Week 2', '2021-05-05 14:10:47'),
(103, 'Day 3', '2018-B01-10044', 'Camera installation at ESP (Expanding Social Protection), Wandegeya Kampala\r\n\r\nCamera configuration\r\n', 'Week 2', '2021-05-05 14:11:20'),
(104, 'Day 4', '2018-B01-10044', 'Camera installation at ESP (Expanding Social Protection), Wandegeya Kampala\r\n\r\nCamera configuration\r\n', 'Week 2', '2021-05-05 14:19:20'),
(105, 'Day 1', '2018-B01-10044', 'Computer cleaning and servicing using a universal foam cleaner, blowers and WD-40 at URS B Kampala', 'Week 3', '2021-05-05 14:20:33'),
(106, 'Day 2', '2018-B01-10044', 'Printer servicing using a blower and form cleaner\r\n', 'Week 3', '2021-05-05 14:21:18'),
(107, 'Day 3', '2018-B01-10044', 'Computer cleaning and servicing using a universal foam cleaner, blowers and WD-40 at URS B Kampala\r\n', 'Week 3', '2021-05-05 14:21:56'),
(108, 'Day 4', '2018-B01-10044', 'Repairing broken think pad screen(Lenovo pc)\r\n', 'Week 3', '2021-05-05 14:22:27'),
(109, 'Day 5', '2018-B01-10044', 'Computer cleaning and servicing using a universal foam cleaner, blowers and WD-40 at URS B Kampala\r\n', 'Week 3', '2021-05-05 14:22:55'),
(110, 'Day 1', '2018-B01-10044', 'Computer cleaning and servicing using a universal foam cleaner, blowers and WD-40 at URS B container village branch, sekyazi mall and Universal Investment Authority (UIA) \r\n', 'Week 4', '2021-05-05 14:23:53'),
(111, 'Day 2', '2018-B01-10044', 'Pre requirements needed to set up cameras in any location ie an NVR, CAT cable, a router for viewing the videos on phones\r\n', 'Week 4', '2021-05-05 14:24:30'),
(112, 'Day 3', '2018-B01-10044', 'Opening my pc checking for the RAM(DDR3), hard disk space where it was 1.5 tb, the mother board which had various connectors connected to it that enabled the power button, keyboard touch pad and the various ports to function\r\n\r\n', 'Week 4', '2021-05-05 14:25:02'),
(113, 'Day 4', '2018-B01-10044', 'Terminating 3 meter long CAT cables that were required by a client which involves using of RJ45s, clipping tool\r\n\r\n', 'Week 4', '2021-05-05 14:25:29'),
(114, 'Day 5', '2018-B01-10044', 'Receiving computers from Redding ton Uganda Limited and verifying whether they are still intact(3)', 'Week 4', '2021-05-05 14:27:44'),
(115, 'Day 1', '2018-B01-10044', 'Overseeing the replacement of an iphone 7s battery which had problems thus we had to buy a new one and charging system where a fiber had to be replaced at Mutaasa kafeero building Kampala\r\n', 'Week 5', '2021-05-05 14:29:02'),
(116, 'Day 2', '2018-B01-10044', 'installation of Microsoft office on a clients pc and activating it for him\r\n', 'Week 5', '2021-05-05 14:29:48'),
(117, 'Day 2', '2018-B071-10022', 'first planning session        ', 'Week 1', '2021-05-05 14:33:17'),
(118, 'Day 3', '2018-B071-10022', 'second planning session', 'Week 1', '2021-05-05 14:34:29'),
(119, 'Day 4', '2018-B071-10022', 'third planning session', 'Week 1', '2021-05-05 14:35:32'),
(120, 'Day 5', '2018-B071-10022', 'fourth planning session', 'Week 1', '2021-05-05 14:36:49'),
(121, 'Day 6', '2018-B071-10022', 'last day of planning & conclusion of planning phase', 'Week 1', '2021-05-05 14:37:42'),
(122, 'Day 3', '2018-B01-10044', 'Managing the Rackmount website which involves posts latest stock, adding images to the site so as to get more clients online', 'Week 5', '2021-05-05 14:38:57'),
(123, 'Day 3', '2018-B01-10044', 'Managing the Rackmount website which involves posts latest stock, adding images to the site so as to get more clients online', 'Week 5', '2021-05-05 14:40:35'),
(124, 'Day 1', '2018-B071-10022', 'discussion of research/internship topic ', 'Week 2', '2021-05-05 14:40:38'),
(125, 'Day 2', '2018-B071-10022', 'formulation of research questions', 'Week 2', '2021-05-05 14:41:26'),
(126, 'Day 4', '2018-B01-10044', 'Windows installation on clients pcs How to install windows on brand new pcs using Rufus which made the flash drive boo table', 'Week 5', '2021-05-05 14:41:35'),
(127, 'Day 3', '2018-B071-10022', 'identification of user and system requirements ', 'Week 2', '2021-05-05 14:42:25'),
(128, 'Day 5', '2018-B01-10044', 'Adding 4 gb ram to clients p cs (DDR 4)\r\nHow to add RAM to any computer depending on its RAM slot\r\n', 'Week 5', '2021-05-05 14:42:34'),
(129, 'Day 4', '2018-B071-10022', 'analysis of all requirements', 'Week 2', '2021-05-05 14:43:23'),
(130, 'Day 5', '2018-B071-10022', 'finalized and concluded the research and analysis ', 'Week 2', '2021-05-05 14:44:21'),
(131, 'Day 6', '2018-B071-10022', 'Break  ', 'Week 2', '2021-05-05 14:44:56'),
(132, 'Day 1', '2018-B01-10044', 'Overseeing the replacement of a Samsung A10 faulty screen that cost 500000 Uganda shillings  to replace it\r\n', 'Week 6', '2021-05-05 14:45:03'),
(133, 'Day 2', '2018-B01-10044', 'Pipping which involves connecting pipes which CAT 6 cables will pass in \r\nThis involves also using a chizzle that will penetrate the cement since the pipes are laid underground in a building in Nalya (Camera installation)\r\n', 'Week 6', '2021-05-05 14:45:41'),
(134, 'Day 1', '2018-B071-10022', 'initialization of system designs', 'Week 3', '2021-05-05 14:46:08'),
(135, 'Day 3', '2018-B01-10044', 'Pipping which involves connecting pipes which CAT 6 cables will pass in \r\nThis involves also using a chizzle that will penetrate the cement since the pipes are laid underground in a building in Nalya (Camera installation)\r\n\r\n\r\n', 'Week 6', '2021-05-05 14:46:17'),
(136, 'Day 2', '2018-B071-10022', 'developing the system flow charts', 'Week 3', '2021-05-05 14:47:14'),
(137, 'Day 4', '2018-B01-10044', 'Pipping which involves connecting pipes which CAT 6 cables will pass in \r\nThis involves also using a chizzle that will penetrate the cement since the pipes are laid underground in a building in Nalya (Camera installation)\r\n', 'Week 6', '2021-05-05 14:47:37'),
(138, 'Day 3', '2018-B071-10022', 'developed data flow diagrams ', 'Week 3', '2021-05-05 14:47:47'),
(139, 'Day 5', '2018-B01-10044', '\r\n\r\nCab-bling which is the actual passing of CAT 6 cables in the pipes using a draw wire since the pipes are long where the draw wire is first fed into the pipe then when its gets out, its tied to a cable then one person receives it as the other feeds the cable (Camera installation)  Nalya', 'Week 6', '2021-05-05 14:48:07'),
(140, 'Day 4', '2018-B071-10022', 'development of the ERD', 'Week 3', '2021-05-05 14:48:26'),
(141, 'Day 1', '2018-B01-10044', 'Cab-bling which is the actual passing of CAT 6 cables in the pipes using a draw wire since the pipes are long where the draw wire is first fed into the pipe then when its gets out, its tied to a cable then one person receives it as the other feeds the cable (Camera installation)  Nalya', 'Week 7', '2021-05-05 14:48:40'),
(142, 'Day 5', '2018-B071-10022', 'development of the system mockups', 'Week 3', '2021-05-05 14:48:51'),
(143, 'Day 2', '2018-B01-10044', 'Cab-bling which is the actual passing of CAT 6 cables in the pipes using a draw wire since the pipes are long where the draw wire is first fed into the pipe then when its gets out, its tied to a cable then one person receives it as the other feeds the cable (Camera installation)  Nalya', 'Week 7', '2021-05-05 14:49:14'),
(144, 'Day 6', '2018-B071-10022', 'Break', 'Week 3', '2021-05-05 14:49:22'),
(145, 'Day 3', '2018-B01-10044', 'Overseeing the repairing of a leno vo think pad that had charging issues where the charging ice in the laptop (the charging port)wasn\'t working no more making it not to power on\r\n', 'Week 7', '2021-05-05 14:49:37'),
(146, 'Day 4', '2018-B01-10044', 'Managing the Rackmount website which involves posts latest stock, adding images to the site so as to get more clients online', 'Week 7', '2021-05-05 14:50:01'),
(147, 'Day 5', '2018-B01-10044', 'Windows installation on clients pcs ', 'Week 7', '2021-05-05 14:50:24'),
(148, 'Day 1', '2018-B071-10022', 'initialization of system development', 'Week 4', '2021-05-05 14:52:18'),
(149, 'Day 2', '2018-B071-10022', 'UI development', 'Week 4', '2021-05-05 14:52:56'),
(150, 'Day 3', '2018-B071-10022', 'UI development', 'Week 4', '2021-05-05 14:53:08'),
(151, 'Day 4', '2018-B071-10022', 'UI development', 'Week 4', '2021-05-05 14:53:19'),
(152, 'Day 5', '2018-B071-10022', 'UI development', 'Week 4', '2021-05-05 14:53:33'),
(153, 'Day 6', '2018-B071-10022', 'Break', 'Week 4', '2021-05-05 14:53:47'),
(154, 'Day 1', '2018-B071-10022', '              start of UX development        ', 'Week 5', '2021-05-05 14:55:19'),
(155, 'Day 1', '2018-B01-10044', 'managing the rackmount facebook page', 'Week 8', '2021-05-05 14:55:32'),
(156, 'Day 2', '2018-B071-10022', 'UX development', 'Week 5', '2021-05-05 14:55:43'),
(157, 'Day 3', '2018-B071-10022', 'UX development', 'Week 5', '2021-05-05 14:56:09'),
(158, 'Day 4', '2018-B071-10022', 'UX development', 'Week 5', '2021-05-05 14:56:20'),
(159, 'Day 5', '2018-B071-10022', 'UX development', 'Week 5', '2021-05-05 14:56:37'),
(160, 'Day 6', '2018-B071-10022', 'Break', 'Week 5', '2021-05-05 14:56:51'),
(161, 'Day 1', '2018-B071-10022', '              start of Back End development        ', 'Week 6', '2021-05-05 14:57:25'),
(162, 'Day 2', '2018-B071-10022', 'Back End development', 'Week 6', '2021-05-05 14:57:37'),
(163, 'Day 3', '2018-B071-10022', 'Back End development', 'Week 6', '2021-05-05 14:57:48'),
(164, 'Day 4', '2018-B071-10022', 'Back End development', 'Week 6', '2021-05-05 14:58:00'),
(165, 'Day 5', '2018-B071-10022', 'Back End development', 'Week 6', '2021-05-05 14:58:10'),
(166, 'Day 6', '2018-B071-10022', 'Break', 'Week 6', '2021-05-05 14:58:30'),
(167, 'Day 1', '2018-B071-10022', 'Start of Report writing', 'Week 7', '2021-05-05 15:00:54'),
(168, 'Day 2', '2018-B071-10022', 'Report writing', 'Week 7', '2021-05-05 15:01:11'),
(169, 'Day 3', '2018-B071-10022', 'Report writing', 'Week 7', '2021-05-05 15:01:22'),
(170, 'Day 4', '2018-B071-10022', 'Report writing', 'Week 7', '2021-05-05 15:01:33'),
(171, 'Day 5', '2018-B071-10022', 'Report writing', 'Week 7', '2021-05-05 15:02:13'),
(172, 'Day 6', '2018-B071-10022', 'Break', 'Week 7', '2021-05-05 15:02:26'),
(173, 'Day 1', '2018-B071-10022', 'Start of Testing and debugging the Application', 'Week 8', '2021-05-05 15:03:20'),
(174, 'Day 2', '2018-B071-10022', 'debugging the Application', 'Week 8', '2021-05-05 15:03:48'),
(175, 'Day 3', '2018-B071-10022', 'Testing the Application', 'Week 8', '2021-05-05 15:04:11'),
(176, 'Day 4', '2018-B071-10022', 'Re-Testing the Application', 'Week 8', '2021-05-05 15:04:55'),
(177, 'Day 5', '2018-B071-10022', 'End of Testing and debugging the Application', 'Week 8', '2021-05-05 15:05:14'),
(178, 'Day 6', '2018-B071-10022', 'Pending presentation of the system', 'Week 8', '2021-05-05 15:05:52'),
(179, 'Day 2', '2018-B071-10001', 'First planning session', 'Week 1', '2021-05-05 15:09:43'),
(180, 'Day 2', '2018-BO71-10026', 'first planning session', 'Week 1', '2021-05-05 15:09:59'),
(181, 'Day 3', '2018-BO71-10026', 'second planning session', 'Week 1', '2021-05-05 15:10:45'),
(182, 'Day 3', '2018-B071-10001', 'second planning session', 'Week 1', '2021-05-05 15:11:04'),
(183, 'Day 4', '2018-BO71-10026', 'third planning session', 'Week 1', '2021-05-05 15:12:55'),
(184, 'Day 5', '2018-BO71-10026', 'fourth planning session', 'Week 1', '2021-05-05 15:13:45'),
(185, 'Day 3', '2018-B071-10001', '              second planning session        ', 'Week 1', '2021-05-05 15:14:08'),
(186, 'Day 6', '2018-BO71-10026', 'last day of planning and conclusion of planning phase', 'Week 1', '2021-05-05 15:16:39'),
(187, 'Day 1', '2018-BO71-10026', 'discussion of research/internship topic', 'Week 2', '2021-05-05 15:19:49'),
(188, 'Day 3', '2018-BO71-10026', 'identification of user and system requirements', 'Week 2', '2021-05-05 15:20:54'),
(189, 'Day 4', '2018-BO71-10026', 'finalized and concluded the research and analysis', 'Week 2', '2021-05-05 15:22:09'),
(190, 'Day 5', '2018-BO71-10026', 'finalized and concluded the research and analysis', 'Week 2', '2021-05-05 15:23:23'),
(191, 'Day 6', '2018-BO71-10026', 'Break', 'Week 2', '2021-05-05 15:23:51'),
(192, 'Day 4', '2018-B071-10001', 'third planning session', 'Week 1', '2021-05-05 15:29:20'),
(193, 'Day 5', '2018-B071-10001', 'fourth planning session', 'Week 1', '2021-05-05 15:29:49'),
(194, 'Day 5', '2018-B071-10001', 'last day of planning and conclusion of the planning phase.', 'Week 1', '2021-05-05 15:30:57'),
(195, 'Day 1', '2018-B071-10001', 'discussion of research/internship topic', 'Week 2', '2021-05-05 15:41:33'),
(196, 'Day 2', '2018-B071-10001', 'formulation of research questions', 'Week 2', '2021-05-05 15:43:40'),
(197, 'Day 2', '2018-B071-10001', 'formulation of research questions', 'Week 2', '2021-05-05 15:43:43'),
(198, 'Day 3', '2018-B071-10001', 'identification of user and system requirements', 'Week 2', '2021-05-05 15:44:51'),
(199, 'Day 4', '2018-B071-10001', 'analysis of all requirements', 'Week 2', '2021-05-05 15:45:42'),
(200, 'Day 5', '2018-B071-10001', 'finalized and concluded the research and analysis', 'Week 2', '2021-05-05 15:47:01'),
(201, 'Day 6', '2018-B071-10001', 'Break', 'Week 2', '2021-05-05 15:47:25'),
(202, 'Day 1', '2018-B071-10001', 'initialization of system designs', 'Week 3', '2021-05-05 15:48:16'),
(203, 'Day 2', '2018-B071-10001', 'developing the system flow charts', 'Week 3', '2021-05-05 15:49:09'),
(204, 'Day 3', '2018-B071-10001', 'developed data flow diagrams', 'Week 3', '2021-05-05 15:49:43'),
(205, 'Day 4', '2018-B071-10001', 'development of the ERDs', 'Week 3', '2021-05-05 15:50:19'),
(206, 'Day 5', '2018-B071-10001', 'development of the system mockups', 'Week 3', '2021-05-05 15:50:48'),
(207, 'Day 6', '2018-B071-10001', 'Break', 'Week 3', '2021-05-05 15:51:29'),
(208, 'Day 1', '2018-B071-10001', 'initialization of the system development', 'Week 4', '2021-05-05 15:52:12'),
(209, 'Day 2', '2018-B071-10001', 'UI development', 'Week 4', '2021-05-05 15:52:45'),
(210, 'Day 3', '2018-B071-10001', 'UI development', 'Week 4', '2021-05-05 15:53:11'),
(211, 'Day 4', '2018-B071-10001', 'UI development', 'Week 4', '2021-05-05 15:53:28'),
(212, 'Day 5', '2018-B071-10001', 'UI development', 'Week 4', '2021-05-05 15:53:51'),
(213, 'Day 6', '2018-B071-10001', 'Break', 'Week 4', '2021-05-05 15:54:17'),
(214, 'Day 1', '2018-B071-10001', 'start of the UX development', 'Week 5', '2021-05-05 15:56:16'),
(215, 'Day 2', '2018-B071-10001', 'UX development', 'Week 5', '2021-05-05 15:56:36'),
(216, 'Day 3', '2018-B071-10001', 'UX development', 'Week 5', '2021-05-05 15:56:54'),
(217, 'Day 4', '2018-B071-10001', 'UX development', 'Week 5', '2021-05-05 15:57:33'),
(218, 'Day 5', '2018-B071-10001', 'UX development', 'Week 5', '2021-05-05 15:57:56'),
(219, 'Day 6', '2018-B071-10001', 'Break', 'Week 5', '2021-05-05 15:58:20'),
(220, 'Day 1', '2018-B071-10001', 'start of the backend development', 'Week 6', '2021-05-05 15:59:03'),
(221, 'Day 2', '2018-B071-10001', 'Backend development', 'Week 6', '2021-05-05 15:59:29'),
(222, 'Day 3', '2018-B071-10001', 'Backend development', 'Week 6', '2021-05-05 15:59:48'),
(223, 'Day 4', '2018-B071-10001', 'Backend development', 'Week 6', '2021-05-05 16:00:09'),
(224, 'Day 5', '2018-B071-10001', 'Break', 'Week 6', '2021-05-05 16:00:46'),
(225, 'Day 1', '2018-B071-10001', 'start of report writing', 'Week 7', '2021-05-05 16:01:57'),
(226, 'Day 2', '2018-B071-10001', 'Report writing', 'Week 7', '2021-05-05 16:02:45'),
(227, 'Day 3', '2018-B071-10001', 'Report writing', 'Week 7', '2021-05-05 16:03:12'),
(228, 'Day 6', '2018-B071-10001', 'break', 'Week 7', '2021-05-05 16:05:35'),
(229, 'Day 4', '2018-B071-10001', 'Report writing', 'Week 7', '2021-05-05 16:06:21'),
(230, 'Day 5', '2018-B071-10001', 'Report writing', 'Week 7', '2021-05-05 16:07:05'),
(231, 'Day 1', '2018-B071-10001', 'start of testing and debugging application', 'Week 8', '2021-05-05 16:08:06'),
(232, 'Day 2', '2018-B071-10001', ' debugging the application', 'Week 8', '2021-05-05 16:08:36'),
(233, 'Day 3', '2018-B071-10001', 'testing the application', 'Week 8', '2021-05-05 16:09:04'),
(234, 'Day 4', '2018-B071-10001', 'Re-testing the application', 'Week 8', '2021-05-05 16:09:36'),
(235, 'Day 5', '2018-B071-10001', 'end of testing and debugging the application', 'Week 8', '2021-05-05 16:11:25'),
(236, 'Day 6', '2018-B071-10001', 'pending presentation of the system', 'Week 8', '2021-05-05 16:12:00'),
(237, 'Day 1', '2018-BO71-10026', 'Initialization of the system design', 'Week 3', '2021-05-06 12:31:24'),
(238, 'Day 2', '2018-BO71-10026', 'development of data flow chart', 'Week 3', '2021-05-06 12:32:21'),
(239, 'Day 3', '2018-BO71-10026', 'development of data flow diagram', 'Week 3', '2021-05-06 12:33:13'),
(240, 'Day 4', '2018-BO71-10026', 'development of ERDS', 'Week 3', '2021-05-06 12:34:00'),
(241, 'Day 5', '2018-BO71-10026', 'development of system mockups', 'Week 3', '2021-05-06 12:34:38'),
(242, 'Day 6', '2018-BO71-10026', 'Break', 'Week 3', '2021-05-06 12:35:01'),
(243, 'Day 1', '2018-BO71-10026', 'initialization of the system development', 'Week 4', '2021-05-06 12:35:46'),
(244, 'Day 2', '2018-BO71-10026', 'UI development', 'Week 4', '2021-05-06 12:36:25'),
(245, 'Day 3', '2018-BO71-10026', 'UI development', 'Week 4', '2021-05-06 12:36:58'),
(246, 'Day 4', '2018-BO71-10026', 'UI development', 'Week 4', '2021-05-06 12:37:29'),
(247, 'Day 5', '2018-BO71-10026', 'UI development', 'Week 4', '2021-05-06 12:37:48'),
(248, 'Day 6', '2018-BO71-10026', 'Break', 'Week 4', '2021-05-06 12:38:15'),
(249, 'Day 1', '2018-BO71-10026', 'start of UX development', 'Week 5', '2021-05-06 12:38:59'),
(250, 'Day 2', '2018-BO71-10026', 'UX development', 'Week 5', '2021-05-06 12:39:25'),
(251, 'Day 3', '2018-BO71-10026', 'UX development', 'Week 5', '2021-05-06 12:39:42'),
(252, 'Day 4', '2018-BO71-10026', 'UX development', 'Week 5', '2021-05-06 12:40:13'),
(253, 'Day 5', '2018-BO71-10026', 'UX development', 'Week 5', '2021-05-06 12:40:34'),
(254, 'Day 6', '2018-BO71-10026', 'Break', 'Week 5', '2021-05-06 12:40:59'),
(255, 'Day 1', '2018-BO71-10026', '             start of backend development     ', 'Week 6', '2021-05-06 12:42:03'),
(256, 'Day 2', '2018-BO71-10026', '           Backend development       ', 'Week 6', '2021-05-06 12:42:55'),
(257, 'Day 3', '2018-BO71-10026', '             Backend development        ', 'Week 6', '2021-05-06 12:43:19'),
(258, 'Day 4', '2018-BO71-10026', '             Backend development      ', 'Week 6', '2021-05-06 12:43:38'),
(259, 'Day 5', '2018-BO71-10026', '            Backend development       ', 'Week 6', '2021-05-06 12:44:08'),
(260, 'Day 1', '2018-BO71-10026', 'starting of the report', 'Week 7', '2021-05-06 12:50:08'),
(261, 'Day 2', '2018-BO71-10026', 'Report writing', 'Week 7', '2021-05-06 12:50:47'),
(262, 'Day 3', '2018-BO71-10026', 'Report writing', 'Week 7', '2021-05-06 12:51:03'),
(263, 'Day 4', '2018-BO71-10026', 'Report writing', 'Week 7', '2021-05-06 12:51:21'),
(264, 'Day 5', '2018-BO71-10026', 'Report writing', 'Week 7', '2021-05-06 12:51:49'),
(265, 'Day 6', '2018-BO71-10026', 'Break', 'Week 7', '2021-05-06 12:52:09'),
(266, 'Day 1', '2018-BO71-10026', 'start of testing and debugging of application', 'Week 8', '2021-05-06 12:53:27'),
(267, 'Day 2', '2018-BO71-10026', 'debugging of application', 'Week 8', '2021-05-06 12:53:58'),
(268, 'Day 3', '2018-BO71-10026', 'Testing of the application', 'Week 8', '2021-05-06 12:54:53'),
(269, 'Day 4', '2018-BO71-10026', 'Re-testing of the application', 'Week 8', '2021-05-06 12:55:36'),
(270, 'Day 5', '2018-BO71-10026', 'end of testing and debugging of the application', 'Week 8', '2021-05-06 12:56:26'),
(271, 'Day 6', '2018-BO71-10026', 'Pending presentation of the system', 'Week 8', '2021-05-06 12:57:10'),
(272, 'Day 1', '2018-B071-20021', 'meeting with group members and supervisors', 'Week 1', '2021-05-07 12:33:30'),
(273, 'Day 2', '2018-B071-20021', 'first planning session', 'Week 1', '2021-05-07 12:34:40'),
(274, 'Day 3', '2018-B071-20021', 'second planning session', 'Week 1', '2021-05-07 12:35:24'),
(275, 'Day 4', '2018-B071-20021', 'third planning session', 'Week 1', '2021-05-07 12:36:07'),
(276, 'Day 5', '2018-B071-20021', 'fourth planning session', 'Week 1', '2021-05-07 12:36:34'),
(277, 'Day 6', '2018-B071-20021', 'last day of planing and conclusion of the planning phase', 'Week 1', '2021-05-07 12:37:17'),
(278, 'Day 1', '2018-B071-20021', 'discussion of research/ internship topic', 'Week 2', '2021-05-07 12:40:31'),
(279, 'Day 3', '2018-B071-20021', 'identification of user and system requirements', 'Week 2', '2021-05-07 12:42:18'),
(280, 'Day 4', '2018-B071-20021', 'identification of user and system requirements', 'Week 2', '2021-05-07 12:43:02'),
(281, 'Day 4', '2018-B071-20021', 'analysis of all requirements', 'Week 2', '2021-05-07 12:43:29'),
(282, 'Day 6', '2018-B071-20021', 'break', 'Week 2', '2021-05-07 12:45:20'),
(283, 'Day 1', '2018-B071-20021', 'initialization of system designs', 'Week 3', '2021-05-07 12:46:53'),
(284, 'Day 2', '2018-B071-20021', 'developing the system flow charts', 'Week 3', '2021-05-07 12:52:07'),
(285, 'Day 3', '2018-B071-20021', 'developed data flow  diagrams', 'Week 3', '2021-05-07 12:52:41'),
(286, 'Day 4', '2018-B071-20021', 'development of  the ERDs', 'Week 3', '2021-05-07 12:53:29'),
(287, 'Day 5', '2018-B071-20021', 'development of system mockups', 'Week 3', '2021-05-07 12:54:00'),
(288, 'Day 6', '2018-B071-20021', 'break', 'Week 3', '2021-05-07 12:54:22'),
(289, 'Day 4', '2018-B071-20021', 'UI  development', 'Week 4', '2021-05-07 12:58:42'),
(290, 'Day 5', '2018-B071-20021', 'development of the system mockups  development', 'Week 4', '2021-05-07 12:59:41'),
(291, 'Day 1', '2018-B071-20021', 'start of  the UX development  development', 'Week 5', '2021-05-07 13:00:51'),
(292, 'Day 2', '2018-B071-20021', ' UX development', 'Week 5', '2021-05-07 13:01:30'),
(293, 'Day 3', '2018-B071-20021', ' UX development', 'Week 5', '2021-05-07 13:02:36'),
(294, 'Day 4', '2018-B071-20021', ' UX development', 'Week 5', '2021-05-07 13:02:57'),
(295, 'Day 5', '2018-B071-20021', ' UX development', 'Week 5', '2021-05-07 13:03:18'),
(296, 'Day 5', '2018-B071-20021', 'break', 'Week 5', '2021-05-07 13:03:34'),
(297, 'Day 1', '2018-B071-20021', 'start of report writing', 'Week 7', '2021-05-07 13:05:28'),
(298, 'Day 2', '2018-B071-20021', 'report writing', 'Week 7', '2021-05-07 13:06:04'),
(299, 'Day 3', '2018-B071-20021', 'report writing', 'Week 7', '2021-05-07 13:06:28'),
(300, 'Day 3', '2018-B071-20021', 'report writing', 'Week 7', '2021-05-07 13:10:27'),
(301, 'Day 5', '2018-B071-20021', 'End of testing and debugging the  application', 'Week 8', '2021-05-07 15:19:31'),
(302, 'Day 6', '2018-B071-20021', 'pending presentation of the system', 'Week 8', '2021-05-07 15:20:08'),
(303, 'Day 4', '2018-B071-20021', 're-testing the application', 'Week 8', '2021-05-07 15:21:45'),
(304, 'Day 3', '2018-B071-20021', '\r\ntesting the application', 'Week 8', '2021-05-07 15:23:06'),
(305, 'Day 1', '2018-B071-20021', '\r\ndebugging of  the application', 'Week 8', '2021-05-07 15:23:49'),
(306, 'Day 2', '2018-B071-20021', '\r\ndebugging of  the application', 'Week 8', '2021-05-07 15:24:12'),
(307, 'Day 1', '2018-B071-20021', 'initialization of the system deveopment', 'Week 4', '2021-05-07 15:26:18'),
(308, 'Day 2', '2018-B071-20021', 'UI development', 'Week 4', '2021-05-07 15:26:50'),
(309, 'Day 3', '2018-B071-20021', 'UI development', 'Week 4', '2021-05-07 15:27:01'),
(310, 'Day 6', '2018-B071-20021', 'BREAK', 'Week 4', '2021-05-07 15:27:22'),
(311, 'Day 2', '2018-B071-10021', '              Ux development        ', 'Week 1', '2021-05-09 23:59:51'),
(312, 'Day 1', '2018-B071-10021', 'meeting with group members and supervisors', 'Week 1', '2021-05-22 13:42:30'),
(313, 'Day 6', '2018-B071-10021', 'break', 'Week 7', '2021-05-22 13:46:16'),
(314, 'Day 6', '2018-B071-10021', 'break', 'Week 7', '2021-05-22 13:46:41'),
(315, 'Day 5', '2018-B071-10021', 'report writing', 'Week 7', '2021-05-22 13:47:40'),
(316, 'Day 4', '2018-B071-10021', 'report writing', 'Week 7', '2021-05-22 13:47:57'),
(317, 'Day 3', '2018-B071-10021', 'report writing', 'Week 7', '2021-05-22 13:48:17'),
(318, 'Day 1', '2018-B071-10021', 'start  of report writing', 'Week 7', '2021-05-22 13:48:50'),
(319, 'Day 2', '2018-B071-10021', 'start  of report writing', 'Week 7', '2021-05-22 13:49:11'),
(320, 'Day 2', '2018-B071-10021', 'start  of report writing', 'Week 7', '2021-05-22 13:50:02'),
(321, 'Day 1', '2018-B071-10021', 'meeting and debugging of the application', 'Week 8', '2021-05-22 13:51:10'),
(322, 'Day 2', '2018-B071-10021', 'debugging of the application', 'Week 8', '2021-05-22 13:51:34'),
(323, 'Day 3', '2018-B071-10021', 'Testing the application', 'Week 8', '2021-05-22 13:51:55'),
(324, 'Day 4', '2018-B071-10021', 'Re-testing the application', 'Week 8', '2021-05-22 13:52:21'),
(325, 'Day 5', '2018-B071-10021', ' End of testing and bugging the testing the application', 'Week 8', '2021-05-22 13:53:27'),
(326, 'Day 6', '2018-B071-10021', 'Pending presentation of the  system', 'Week 8', '2021-05-22 13:54:09'),
(327, 'Day 6', '2018-B071-10021', 'Pending presentation of the  system', 'Week 8', '2021-05-22 13:55:37'),
(328, 'Day 1', '2018-B071-10021', 'Start of the  UX Development', 'Week 5', '2021-05-22 13:57:02'),
(329, 'Day 2', '2018-B071-10021', 'UX Development', 'Week 5', '2021-05-22 13:57:23'),
(330, 'Day 3', '2018-B071-10021', 'Timetable development', 'Week 1', '2021-07-01 18:44:59'),
(331, 'Day 4', '2018-B071-10021', 'Ux development', 'Week 1', '2021-07-01 18:45:22'),
(332, 'Day 5', '2018-B071-10021', 'Meeting and developing the interfaces', 'Week 1', '2021-07-01 18:46:14'),
(333, 'Day 6', '2018-B071-10021', 'Break', 'Week 1', '2021-07-01 18:46:37'),
(334, 'Day 3', '2018-B071-10021', 'Break', 'Week 2', '2021-07-01 18:47:00'),
(335, 'Day 4', '2018-B071-10021', 'UX development', 'Week 2', '2021-07-01 18:47:59'),
(336, 'Day 3', '2018-B071-10021', 'Supervisor \r\nmeeting', 'Week 5', '2021-07-01 18:48:43'),
(337, 'Day 4', '2018-B071-10021', 'Supervisor meeting', 'Week 6', '2021-07-01 18:49:12'),
(338, 'Day 3', '2018-B071-10021', 'UI  changes and agreements', 'Week 3', '2021-07-01 18:51:23'),
(339, 'Day 6', '2018-B071-10021', 'System  review', 'Week 5', '2021-07-01 18:51:58'),
(340, 'Day 2', '2018-B071-10021', 'System development', 'Week 2', '2021-07-01 18:52:31'),
(341, 'Day 1', '2026-B294-20897', '              Cleaning servers        its was really tiresome', 'Week 2', '2026-04-28 17:19:12'),
(342, 'Day 3', '2026-B294-20897', 'Srever cleaning', 'Week 1', '2026-04-28 18:39:15'),
(343, 'Day 4', '2026-B294-20897', 'Testing of system', 'Week 4', '2026-04-28 18:39:41'),
(344, 'Day 5', '2026-B294-20897', 'Outing so good', 'Week 3', '2026-04-28 19:33:16');

-- --------------------------------------------------------

--
-- Table structure for table `logbookcoments`
--

CREATE TABLE `logbookcoments` (
  `id` int(5) NOT NULL,
  `dateofentry` varchar(30) NOT NULL,
  `weeknumber` varchar(30) NOT NULL,
  `weekcomment` varchar(5000) NOT NULL,
  `studentid` varchar(30) NOT NULL,
  `supervisorid` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mark`
--

CREATE TABLE `mark` (
  `student_id` varchar(50) NOT NULL,
  `univ_supervisor_id` varchar(13) NOT NULL,
  `answer1` varchar(200) NOT NULL,
  `answer2` varchar(200) NOT NULL,
  `answer3` varchar(200) NOT NULL,
  `answer4` varchar(200) NOT NULL,
  `answer5` varchar(200) NOT NULL,
  `answer6` varchar(200) NOT NULL,
  `answer7` varchar(200) NOT NULL,
  `answer8` varchar(200) NOT NULL,
  `answer9` varchar(200) NOT NULL,
  `answer10` varchar(200) NOT NULL,
  `answer11` varchar(200) NOT NULL,
  `answer12` varchar(200) NOT NULL,
  `answer13` varchar(200) NOT NULL,
  `answer14` varchar(200) NOT NULL,
  `chapter1` varchar(200) NOT NULL,
  `chapter2` varchar(200) NOT NULL,
  `chapter3` varchar(200) NOT NULL,
  `chapter4` varchar(200) NOT NULL,
  `reference` varchar(200) NOT NULL,
  `others` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_recovery`
--

CREATE TABLE `password_recovery` (
  `recovery_id` int(11) NOT NULL AUTO_INCREMENT,
  `recovery_password` varchar(40) NOT NULL,
  `status` varchar(30) NOT NULL,
  `user_id` varchar(50) NOT NULL DEFAULT '',
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `student_id` varchar(50) NOT NULL,
  `fname` varchar(30) NOT NULL,
  `lname` varchar(30) NOT NULL,
  `univ_supervisor_id` varchar(30) DEFAULT NULL,
  `f_supervisor_id` varchar(30) DEFAULT NULL,
  `course` varchar(30) NOT NULL,
  `tel` varchar(30) NOT NULL,
  `email` varchar(230) NOT NULL,
  `placement_id` varchar(30) DEFAULT NULL,
  `campus` varchar(30) DEFAULT NULL,
  `pic` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `universitysupervisor`
--

CREATE TABLE `universitysupervisor` (
  `id` int(5) NOT NULL,
  `univ_supervisor_id` varchar(30) DEFAULT NULL,
  `fname` varchar(30) NOT NULL,
  `lname` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `tel` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `universitysupervisor`
--

INSERT INTO `universitysupervisor` (`id`, `univ_supervisor_id`, `fname`, `lname`, `email`, `tel`) VALUES
(10, 'UMU0005', 'Eva', 'Mirembe ', 'emirembe@umu.ac.ug', '+256 703 630016'),
(11, 'UMU0006', 'Semwezi', 'Andrew', 'assemwezi@umu.ac.ug', '0782 366920 '),
(12, 'UMU0007', 'Brian', 'Muchake ', 'bmuchake@umu.ac.ug', '+256 701 178573'),
(13, 'UMU0008', 'SSEMALUULU ', 'PAUL', 'pssemaluulu@umu.ac.ug', '+256 704 179189'),
(14, 'UMU0009', 'Lucy', 'Nanteza', 'nbabirye@umu.ac.ug ', '0773042429'),
(15, 'UMU0010', 'Samuel', 'Lubowa', 'slubowa@umu.ac.ug', '0772084723'),
(16, 'UMU0011', 'Violet', 'Nagawa', 'vnagawa@umu.ac.ug', '0752802254'),
(17, 'UMU0012', 'Sarah', 'Hanghujja', 'shanghujja@umu.ac.ug ', '0772947978'),
(18, 'UMU0013', 'Peter', 'Kalema', 'pkalema@umu.ac.ug', '0702724227'),
(20, 'UMU0015', 'Joseph Brian', 'Kasozi', 'bkasozi@umu.ac.ug', '+256757355841'),
(21, 'UMU0016', 'Supervisor', 'Brian', 'briankasozi@gmail.com', '0774350156'),
(22, 'UMU0017', 'Peter', 'Testing', 'mwebesaemmanuel09@gmail.com', '07657576558'),
(23, 'UMU0018', 'Emmanuel', 'Mwebesa', 'emwebesa@umu.ac.ug', '07657576558');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` varchar(30) NOT NULL,
  `username` varchar(230) NOT NULL,
  `password` varchar(50) NOT NULL,
  `designation` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `designation`) VALUES
('ADMIN2026', 'emwebesa@umu.ac.ug', 'User@2026', 'admin'),
('F0001', 'bkasozi@umu.ac.ug', 'changeme0336', 'fieldsupervisor'),
('UMU0005', 'emirembe@umu.ac.ug', '212365', 'universitysupervisor'),
('UMU0006', 'assemwezi@umu.ac.ug', '284536', 'universitysupervisor'),
('UMU0007', 'bmuchake@umu.ac.ug', '545539', 'universitysupervisor'),
('UMU0008', 'pssemaluulu@umu.ac.ug', '419882', 'universitysupervisor'),
('UMU0009', 'nbabirye@umu.ac.ug ', '308552', 'universitysupervisor'),
('UMU0010', 'slubowa@umu.ac.ug', '834165', 'universitysupervisor'),
('UMU0011', 'vnagawa@umu.ac.ug', '213556', 'universitysupervisor'),
('UMU0012', 'shanghujja@umu.ac.ug ', '331034', 'universitysupervisor'),
('UMU0013', 'pkalema@umu.ac.ug', '723585', 'universitysupervisor'),
('UMU0016', 'briankasozi@gmail.com', '247771', 'universitysupervisor');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `evaluation`
--
ALTER TABLE `evaluation`
  ADD PRIMARY KEY (`evaluation_id`);

--
-- Indexes for table `fieldsupervisor`
--
ALTER TABLE `fieldsupervisor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `internplacement`
--
ALTER TABLE `internplacement`
  ADD PRIMARY KEY (`placement_id`);

--
-- Indexes for table `internshipmarks`
--
ALTER TABLE `internshipmarks`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `logbook`
--
ALTER TABLE `logbook`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logbookcoments`
--
ALTER TABLE `logbookcoments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mark`
--
ALTER TABLE `mark`
  ADD UNIQUE KEY `uniq_mark_student` (`student_id`);

--
-- Indexes for table `password_recovery`
--
ALTER TABLE `password_recovery`
  ADD PRIMARY KEY (`recovery_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `universitysupervisor`
--
ALTER TABLE `universitysupervisor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `evaluation`
--
ALTER TABLE `evaluation`
  MODIFY `evaluation_id` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fieldsupervisor`
--
ALTER TABLE `fieldsupervisor`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `internshipmarks`
--
ALTER TABLE `internshipmarks`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logbook`
--
ALTER TABLE `logbook`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=345;

--
-- AUTO_INCREMENT for table `logbookcoments`
--
ALTER TABLE `logbookcoments`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `password_recovery`
--
ALTER TABLE `password_recovery`
  MODIFY `recovery_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `universitysupervisor`
--
ALTER TABLE `universitysupervisor`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
